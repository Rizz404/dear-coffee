/**
 * AI Barista chat panel. Vanilla JS, no framework: sends guest messages to
 * the Laravel backend and renders both plain text and the structured
 * ui_payload the AI's tools attach (menu cards, seating options, table
 * availability, reservation confirmations, handover notices) as real DOM,
 * not markdown-in-a-bubble.
 */
import { getJson, postJson } from './shared/api.js';
import { renderChatText } from './shared/chat-text.js';
import { escapeHtml } from './shared/dom.js';

function initBarista() {
    const root = document.getElementById('barista-app');
    const widget = document.querySelector('[data-chat-widget]');
    if (!root || !widget) return;

    const config = {
        startUrl: root.dataset.startUrl,
        messageUrl: root.dataset.messageUrl,
        historyUrl: root.dataset.historyUrl,
        storageKey: root.dataset.storageKey,
        locale: root.dataset.locale,
        currency: root.dataset.currency,
        homeUrl: root.dataset.homeUrl,
        itemUrlTemplate: root.dataset.itemUrl,
        staffUrl: root.dataset.staffUrl,
        terms: JSON.parse(root.dataset.terms || '{}'),
        labels: {
            placeholder: root.dataset.labelPlaceholder,
            send: root.dataset.labelSend,
            open: root.dataset.labelOpen,
            close: root.dataset.labelClose,
            intro: root.dataset.labelIntro,
            voiceStart: root.dataset.labelVoiceStart,
            voiceStop: root.dataset.labelVoiceStop,
            voiceListening: root.dataset.labelVoiceListening,
            voiceDenied: root.dataset.labelVoiceDenied,
            soldOut: root.dataset.labelSoldOut,
            guests: root.dataset.labelGuests,
            availableSlots: root.dataset.labelAvailableSlots,
            noAvailability: root.dataset.labelNoAvailability,
            reservationReceived: root.dataset.labelReservationReceived,
            reference: root.dataset.labelReference,
            feeFree: root.dataset.labelFeeFree,
            fee: root.dataset.labelFee,
            thinking: root.dataset.labelThinking,
            handedOver: root.dataset.labelHandedOver,
            statusSent: root.dataset.labelStatusSent,
            statusWaiting: root.dataset.labelStatusWaiting,
            statusReplied: root.dataset.labelStatusReplied,
            chatExpand: root.dataset.labelChatExpand,
            chatCollapse: root.dataset.labelChatCollapse,
            draftTitle: root.dataset.labelDraftTitle,
            draftBody: root.dataset.labelDraftBody,
            draftKeep: root.dataset.labelDraftKeep,
            draftDiscard: root.dataset.labelDraftDiscard,
            viewDetails: root.dataset.labelViewDetails,
            itemDetailsQuestion: root.dataset.labelItemDetailsQuestion,
            reserveTable: root.dataset.labelReserveTable,
            reserveSlotQuestion: root.dataset.labelReserveSlotQuestion,
            reserveThisSlotQuestion: root.dataset.labelReserveThisSlotQuestion,
            reserveStartQuestion: root.dataset.labelReserveStartQuestion,
            reservationPending: root.dataset.labelReservationPending,
            sendWhatsapp: root.dataset.labelSendWhatsapp,
            callCafe: root.dataset.labelCallCafe,
            emailCafe: root.dataset.labelEmailCafe,
            staff: root.dataset.labelStaff,
            contactTeam: root.dataset.labelContactTeam,
            error: root.dataset.labelError,
            slow: root.dataset.labelSlow,
            retry: root.dataset.labelRetry,
        },
    };

    const messagesEl = root.querySelector('[data-messages]');
    const formEl = root.querySelector('[data-chat-form]');
    const inputEl = root.querySelector('[data-chat-input]');
    const submitEl = root.querySelector('[data-chat-submit]');
    const statusBanner = root.querySelector('[data-status-banner]');
    const chatStatus = root.querySelector('[data-chat-status]');
    const thinkingIndicator = root.querySelector('[data-thinking-indicator]');
    const draftDialog = root.querySelector('[data-draft-dialog]');
    const draftKeep = root.querySelector('[data-draft-keep]');
    const draftDiscard = root.querySelector('[data-draft-discard]');
    const chatLog = root.querySelector('#barista-chat-log');
    const closeButton = widget.querySelector('[data-chat-close]');
    const launcher = widget.querySelector('[data-chat-launcher]');
    const newChatButton = widget.querySelector('[data-chat-new]');
    const expandButton = widget.querySelector('[data-chat-expand]');
    const micButton = root.querySelector('[data-chat-mic]');

    let recognition = null;
    let ready = false;
    let busy = false;
    let handedOver = false;
    let knownMessageCount = 0;
    let pollTimer = null;
    // The conversation is part of the floor on wide screens and on the counter; elsewhere a button opens it.
    const wideScreen = window.matchMedia('(min-width: 900px)');
    const onCounter = document.querySelector('[data-stage]')?.dataset.scene === 'home';
    const isDocked = () => onCounter || wideScreen.matches;
    let isOpen = isDocked();
    let draftDialogOpen = false;

    function setChatStatus(text, tone = '') {
        if (!chatStatus) return;

        chatStatus.textContent = text || '';
        chatStatus.className = `chat-status${text ? ` is-${tone}` : ''}`;
        chatStatus.hidden = !text;
    }

    function showDraftDialog() {
        if (!draftDialog) return;

        draftDialogOpen = true;
        draftDialog.hidden = false;
        draftDialog.setAttribute('aria-hidden', 'false');
        requestAnimationFrame(() => draftKeep?.focus());
    }

    function hideDraftDialog({ focusInput = false } = {}) {
        if (!draftDialog) return;

        draftDialogOpen = false;
        draftDialog.hidden = true;
        draftDialog.setAttribute('aria-hidden', 'true');
        if (focusInput) inputEl.focus();
    }

    function syncPanelState() {
        root.classList.toggle('is-open', isOpen);
        root.dataset.chatState = isOpen ? 'open' : 'closed';
        chatLog?.setAttribute('aria-hidden', String(!isOpen));
        formEl?.setAttribute('aria-hidden', String(!isOpen));
        launcher?.setAttribute('aria-expanded', String(isOpen));
    }

    function openPanel({ focus = false } = {}) {
        isOpen = true;
        syncPanelState();
        scrollToBottom();

        if (focus) {
            requestAnimationFrame(() => inputEl.focus());
        }
    }

    function finishClosePanel({ restoreFocus = true } = {}) {
        isOpen = false;
        stopListening({ send: false });
        syncPanelState();
        hideDraftDialog();
        if (restoreFocus) launcher?.focus();
    }

    function closePanel({ confirmDraft = true, restoreFocus = true } = {}) {
        if (isDocked()) return;

        if (confirmDraft && inputEl?.value.trim()) {
            showDraftDialog();
            return;
        }

        finishClosePanel({ restoreFocus });
    }

    closeButton?.addEventListener('click', () => closePanel());
    launcher?.addEventListener('click', () => openPanel({ focus: true }));
    draftKeep?.addEventListener('click', () => hideDraftDialog({ focusInput: true }));
    draftDiscard?.addEventListener('click', () => {
        inputEl.value = '';
        finishClosePanel();
    });
    document.addEventListener('keydown', (event) => {
        if (event.key !== 'Escape') return;

        if (draftDialogOpen) {
            hideDraftDialog({ focusInput: true });
            return;
        }

        if (isOpen) closePanel();
    });
    syncPanelState();
    wideScreen.addEventListener('change', () => {
        isOpen = isDocked();
        syncPanelState();
    });

    const numberLocale = config.locale === 'ja' ? 'ja-JP' : config.locale === 'en' ? 'en-US' : 'id-ID';

    function money(value) {
        const n = Number(value) || 0;
        return `${config.currency} ${new Intl.NumberFormat(numberLocale, { maximumFractionDigits: 0 }).format(n)}`;
    }

    function formatDate(iso) {
        const [year, month, day] = String(iso).split('-').map(Number);
        if (!year) return iso;
        return new Intl.DateTimeFormat(numberLocale, { weekday: 'short', day: 'numeric', month: 'short' }).format(new Date(year, month - 1, day));
    }

    /** Text from the database is shown as text, never as markup. */
    const esc = escapeHtml;

    function term(group, code) {
        return config.terms[group]?.[code] || String(code).replace(/_/g, ' ');
    }

    // Cloudflare drops a request that is still unanswered after 100s, so give
    // up just before that and let the guest retry instead of waiting forever.
    const API_TIMEOUT_MS = 95000;

    async function api(url, body) {
        const result = await postJson(url, body, { timeoutMs: API_TIMEOUT_MS });

        if (!result.ok) {
            const error = new Error(result.body.message || `Request failed (${result.status})`);
            error.status = result.status;
            throw error;
        }

        return result.body;
    }

    function avatarMark() {
        const el = document.createElement('span');
        el.className = 'chat-host-avatar';
        el.setAttribute('aria-hidden', 'true');
        return el;
    }

    function bubble(role, text) {
        const wrap = document.createElement('div');
        wrap.className =
            role === 'guest' ? 'flex justify-end' : 'flex items-end justify-start gap-2';

        if (role !== 'guest') {
            wrap.appendChild(avatarMark());
        }

        const inner = document.createElement('div');
        if (role === 'guest') {
            inputEl.placeholder = config.labels.placeholder; // the example question has done its job
            inner.className = 'chat-me';
            inner.textContent = text;
        } else {
            inner.className = 'chat-prose chat-say';
            inner.innerHTML = renderChatText(text);
        }

        wrap.appendChild(inner);
        return wrap;
    }

    /** A run of result tiles, laid with grout between them like the floor. */
    function card(children) {
        const wrap = document.createElement('div');
        wrap.className = 'chat-tiles';
        children.forEach((child) => wrap.appendChild(child));
        return wrap;
    }

    function tile(html, modifier = '') {
        const el = document.createElement('div');
        el.className = `chat-tile${modifier ? ` ${modifier}` : ''}`;
        el.innerHTML = html;
        return el;
    }

    function pill(text, tone = '') {
        return `<span class="chat-pill${tone ? ` is-${tone}` : ''}">${esc(text)}</span>`;
    }

    function photo(url, alt) {
        return url ? `<img class="chat-tile-photo" src="${esc(url)}" alt="${esc(alt)}">` : '';
    }

    function menuResultCard(item) {
        const featured = ['signature', 'bestseller'];
        // Signature and bestseller lead. Every tag shows: dropping one could hide "halal".
        const tags = (item.tags || []).filter((tag) => config.terms.tag?.[tag])
            .sort((a, b) => featured.includes(b) - featured.includes(a))
            .map((tag) => pill(term('tag', tag), featured.includes(tag) ? 'accent' : '')).join('');
        const el = tile(`
            ${photo(item.image_url, item.name)}
            <div class="chat-tile-body">
                <p class="chat-tile-title">${esc(item.name)}</p>
                <p class="chat-tile-price">${money(item.price)}</p>
                ${tags || item.is_sold_out ? `<p class="chat-pills">${item.is_sold_out ? pill(config.labels.soldOut, 'alert') : ''}${tags}</p>` : ''}
                <button type="button" class="chat-tile-button" data-detail-slug="${esc(item.menu_item_slug)}">${esc(config.labels.viewDetails)}</button>
            </div>
        `, 'is-row');
        el.querySelector('[data-detail-slug]').addEventListener('click', () => {
            sendMessage(config.labels.itemDetailsQuestion.replace(':item', item.name));
        });
        return el;
    }

    function menuDetailCard(item) {
        const tags = (item.tags || []).filter((tag) => config.terms.tag?.[tag]).map((tag) => pill(term('tag', tag))).join('');
        const allergens = (item.allergens || []).map((code) => pill(term('allergen', code), 'alert')).join('');

        return tile(`
            ${photo(item.image_url, item.name)}
            <div class="chat-tile-body">
                <p class="chat-tile-title">${esc(item.name)}</p>
                <p class="chat-tile-price">${money(item.price)}${item.serving ? ` <span>· ${esc(term('serving', item.serving))}</span>` : ''}</p>
                <p class="chat-tile-text">${esc(item.description || '')}</p>
                ${tags || item.is_sold_out ? `<p class="chat-pills">${item.is_sold_out ? pill(config.labels.soldOut, 'alert') : ''}${tags}</p>` : ''}
                ${allergens ? `<p class="chat-pills">${allergens}</p>` : ''}
            </div>
        `, 'is-wide');
    }

    function feeText(feeValue) {
        return Number(feeValue) > 0 ? `${config.labels.fee}: ${money(feeValue)}` : config.labels.feeFree;
    }

    function seatingResultCard(area, payload) {
        const capacity = `${area.min_guests > 1 ? `${area.min_guests}–` : ''}${area.max_guests} ${config.labels.guests}`;
        const el = tile(`
            ${photo(area.thumbnail_url, area.name)}
            <div class="chat-tile-body">
                <p class="chat-tile-title">${esc(area.name)}</p>
                <p class="chat-tile-text">${esc(term('area_type', area.area_type))} · ${esc(capacity)}<br>${esc(feeText(area.reservation_fee))}</p>
                <p class="chat-tile-label">${esc(config.labels.availableSlots)} · ${esc(formatDate(payload.date))}</p>
                <div class="chat-pills" data-slots></div>
            </div>
        `);
        const slots = el.querySelector('[data-slots]');
        area.available_slots.forEach((slot) => {
            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'chat-slot';
            button.textContent = slot.time_range;
            button.addEventListener('click', () => {
                sendMessage(config.labels.reserveSlotQuestion
                    .replace(':area', area.name)
                    .replace(':date', formatDate(payload.date))
                    .replace(':time', slot.time_range)
                    .replace(':guests', payload.guests));
            });
            slots.appendChild(button);
        });
        return el;
    }

    function availabilityCard(payload) {
        if (!payload.available) {
            return tile(`<div class="chat-tile-body"><p>${esc(config.labels.noAvailability)}</p></div>`, 'is-wide');
        }

        const q = payload.quote;
        const el = tile(`
            <div class="chat-tile-body">
                <p class="chat-tile-title">${esc(q.name)}</p>
                <p class="chat-tile-text">${esc(formatDate(q.date))} · ${esc(q.time_range)}</p>
                <p class="chat-tile-price">${esc(feeText(q.reservation_fee))}</p>
                <button type="button" class="chat-tile-button is-primary" data-reserve-slot>${esc(config.labels.reserveTable)}</button>
            </div>
        `, 'is-wide');
        el.querySelector('[data-reserve-slot]').addEventListener('click', () => {
            sendMessage(config.labels.reserveThisSlotQuestion
                .replace(':area', q.name)
                .replace(':date', formatDate(q.date))
                .replace(':time', q.time_range));
        });
        return el;
    }

    function reservationConfirmationCard(payload) {
        const r = payload.reservation;
        const links = [
            ['whatsapp_url', config.labels.sendWhatsapp],
            ['phone_url', config.labels.callCafe],
            ['email_url', config.labels.emailCafe],
        ].filter(([key]) => payload.handover?.[key]);

        const el = tile(`
            <div class="chat-tile-body">
                <p class="chat-tile-title">${esc(config.labels.reservationReceived)}</p>
                <p class="chat-tile-price">${esc(config.labels.reference)}: ${esc(r.reservation_reference)}</p>
                <p class="chat-tile-text">${esc(r.name)} · ${esc(formatDate(r.date))} · ${esc(r.time_range)} · ${esc(r.guests)} ${esc(config.labels.guests)}<br>${esc(feeText(r.deposit_total))}</p>
                <p class="chat-tile-text">${esc(config.labels.reservationPending)}</p>
                <div class="chat-pills" data-links></div>
            </div>
        `, 'is-wide is-done');

        links.forEach(([key, label]) => {
            const link = document.createElement('a');
            link.href = payload.handover[key];
            link.target = '_blank';
            link.rel = 'noopener';
            link.className = 'chat-slot';
            link.textContent = label;
            el.querySelector('[data-links]').appendChild(link);
        });

        return el;
    }

    /** A link to the staff scene that closes the chat on the way there. */
    function teamLink(className) {
        const link = document.createElement('a');
        link.href = config.staffUrl;
        link.className = className;
        link.textContent = config.labels.contactTeam;
        link.addEventListener('click', (event) => {
            closePanel({ confirmDraft: false, restoreFocus: false });

            if (link.pathname !== window.location.pathname && window.cafeStage) {
                event.preventDefault();
                window.cafeStage.leave(link.href);
            }
        });
        return link;
    }

    function handoverCard() {
        const el = tile(`<div class="chat-tile-body"><p>${esc(config.labels.handedOver)}</p></div>`, 'is-wide is-notice');
        el.dataset.handoverCard = '';
        el.firstElementChild.appendChild(teamLink('chat-slot'));
        return el;
    }

    function renderUiPayload(uiPayload) {
        if (!uiPayload || !uiPayload.length) return;

        uiPayload.forEach((payload) => {
            if (payload.type === 'menu_results') {
                messagesEl.appendChild(card(payload.items.map(menuResultCard)));
            } else if (payload.type === 'menu_detail') {
                messagesEl.appendChild(card([menuDetailCard(payload.item)]));
            } else if (payload.type === 'seating_results') {
                messagesEl.appendChild(card(payload.areas.map((area) => seatingResultCard(area, payload))));
            } else if (payload.type === 'availability') {
                messagesEl.appendChild(card([availabilityCard(payload)]));
            } else if (payload.type === 'reservation_confirmation') {
                messagesEl.appendChild(card([reservationConfirmationCard(payload)]));
            } else if (payload.type === 'handover') {
                messagesEl.appendChild(card([handoverCard()]));
            }
        });
    }

    function scrollToBottom() {
        messagesEl.scrollTop = messagesEl.scrollHeight;
    }

    function setBusy(value) {
        busy = value;
        const disabled = busy || !ready || handedOver;
        inputEl.disabled = disabled;
        submitEl.disabled = disabled;
        if (launcher) launcher.disabled = busy || !ready;
        if (newChatButton) newChatButton.disabled = busy || !ready;
        if (micButton) micButton.disabled = disabled;
        root.setAttribute('aria-busy', String(busy));
        if (thinkingIndicator) {
            thinkingIndicator.hidden = !(busy && ready); // loading the history is not "thinking"
        }
        document.querySelectorAll('[data-hero-quick-message]')
            .forEach((button) => { button.disabled = disabled; });
        if (busy) scrollToBottom();
    }

    function showHandedOverBanner() {
        handedOver = true;
        // The handover card in the log already says it; the banner is for when there is none.
        if (!messagesEl.querySelector('[data-handover-card]')) {
            statusBanner.textContent = config.labels.handedOver;
            statusBanner.classList.remove('hidden');
        }
        setChatStatus(config.labels.statusWaiting, 'waiting');
        setBusy(busy);
        startPolling();
    }

    function clearHandedOverBanner() {
        handedOver = false;
        statusBanner.classList.add('hidden');
        setBusy(busy);
        stopPolling();
    }

    function startPolling() {
        if (pollTimer) return;
        pollTimer = setInterval(pollForStaffReplies, 4000);
    }

    function stopPolling() {
        if (pollTimer) {
            clearInterval(pollTimer);
            pollTimer = null;
        }
    }

    async function pollForStaffReplies() {
        const guestToken = localStorage.getItem(config.storageKey);
        if (!guestToken) return;

        try {
            const response = await getJson(config.historyUrl, { guest_token: guestToken });
            if (!response.ok) return;

            const data = response.body;

            if (data.messages.length > knownMessageCount) {
                const newMessages = data.messages.slice(knownMessageCount);
                newMessages.forEach(renderMessage);
                if (newMessages.some((message) => message.role === 'staff')) {
                    setChatStatus(config.labels.statusReplied, 'replied');
                }
                window.cafeSound?.play('incoming');
                knownMessageCount = data.messages.length;
                scrollToBottom();
            }

            if (data.status !== 'handed_over') {
                clearHandedOverBanner();
            }
        } catch {
            // transient network hiccup — try again on the next tick
        }
    }

    function renderMessage(message) {
        if (message.role === 'guest') {
            messagesEl.appendChild(bubble('guest', message.content));
        } else if (message.role === 'assistant') {
            if (message.content) {
                messagesEl.appendChild(bubble('assistant', message.content));
            }
            renderUiPayload(message.ui_payload);
            const chips = actionChips(message.suggested_actions);
            if (chips) messagesEl.appendChild(chips);
        } else if (message.role === 'staff') {
            messagesEl.appendChild(card([staffBubble(message.content)]));
            setChatStatus(config.labels.statusReplied, 'replied');
        } else if (message.role === 'system') {
            messagesEl.appendChild(bubble('assistant', message.content));
        }
    }

    function staffBubble(text) {
        const el = document.createElement('div');
        el.className = 'chat-team';
        el.innerHTML = `<p class="chat-team-name">${esc(config.labels.staff)}</p>${esc(text)}`;
        return el;
    }

    const sceneNames = {
        home: 'home', info: 'home', menu: 'menu', 'menu-item': 'menu_item', seating: 'seating', 'seating-area': 'seating_area',
        facilities: 'facilities', facility: 'facility_detail', reservation: 'reservation', staff: 'handover',
    };

    /**
     * Where the guest is in the cafe, so the barista can answer for "this
     * dish" or the reservation on screen. Never includes name or contact data.
     */
    function uiContext() {
        const pageScene = document.querySelector('[data-stage]')?.dataset.scene || 'home';
        const context = { scene: sceneNames[pageScene] || 'home' };

        const lastSegment = decodeURIComponent(window.location.pathname.split('/').pop());
        if (pageScene === 'menu-item') context.selected_menu_item = lastSegment;
        if (pageScene === 'seating-area') context.selected_seating_area = lastSegment;
        if (pageScene === 'facility') context.selected_facility = Number(lastSegment);

        if (pageScene === 'reservation') {
            try {
                const draft = JSON.parse(sessionStorage.getItem(`dearcoffee_reservation_draft_${root.dataset.cafeSlug}`) || 'null');
                const { reservation_date, time_slot, guests, occasion, seating_area_slug } = draft?.values || {};
                context.reservation = { reservation_date, time_slot, guests, occasion, seating_area_slug };
                if (seating_area_slug) context.selected_seating_area = seating_area_slug;
            } catch { /* no draft to share */ }
        }

        return context;
    }

    function actionChips(actions) {
        if (!actions || !actions.length) return null;

        const wrap = document.createElement('div');
        wrap.className = 'chat-actions';

        actions.forEach((action) => {
            // Booking happens in the conversation itself, so it asks the
            // barista instead of walking to the reservation page.
            if (action.action === 'reserve') {
                const button = document.createElement('button');
                button.type = 'button';
                button.className = 'chat-slot';
                button.textContent = config.labels.reserveTable;
                button.addEventListener('click', () => sendMessage(config.labels.reserveStartQuestion));
                wrap.appendChild(button);
                return;
            }

            // The staff link lives on the handover card itself.
            if (action.action !== 'view_item') return;

            const link = document.createElement('a');
            link.href = config.itemUrlTemplate.replace('__SLUG__', encodeURIComponent(action.item));
            link.className = 'chat-slot';
            link.textContent = config.labels.viewDetails;
            link.addEventListener('click', (event) => {
                closePanel({ confirmDraft: false, restoreFocus: false });

                // Another page: walk there the way the menu does. A panel on
                // this page is just a hash change, so leave it to the browser.
                if (link.pathname !== window.location.pathname && window.cafeStage) {
                    event.preventDefault();
                    window.cafeStage.leave(link.href);
                }
            });
            wrap.appendChild(link);
        });

        return wrap.childElementCount ? wrap : null;
    }

    function errorCard(text, err) {
        const el = tile(`<div class="chat-tile-body"><p>${esc(err.status === 429 ? config.labels.slow : config.labels.error)}</p><div class="chat-pills" data-actions></div></div>`, 'is-wide is-error');

        const retry = document.createElement('button');
        retry.type = 'button';
        retry.className = 'chat-slot';
        retry.textContent = config.labels.retry;
        retry.addEventListener('click', () => {
            el.parentElement.remove();
            sendMessage(text, { retry: true });
        });

        el.querySelector('[data-actions]').append(retry, teamLink('chat-slot'));
        return card([el]);
    }

    async function sendMessage(text, { retry = false } = {}) {
        if (!text.trim() || handedOver || busy || !ready) return;

        const guestToken = localStorage.getItem(config.storageKey);
        if (!guestToken) return;

        openPanel();
        if (!retry) messagesEl.appendChild(bubble('guest', text));
        window.cafeSound?.play('sent');
        scrollToBottom();
        setBusy(true);

        try {
            const data = await api(config.messageUrl, { guest_token: guestToken, message: text, ...uiContext() });
            renderMessage(data.message);
            setChatStatus(config.labels.statusSent, 'sent');
            window.cafeSound?.play('incoming');
            knownMessageCount += 2; // the guest message just sent + the reply just rendered
            if (data.status === 'handed_over') {
                showHandedOverBanner();
            }
        } catch (err) {
            messagesEl.appendChild(errorCard(text, err));
        } finally {
            setBusy(false);
            scrollToBottom();
        }
    }

    async function boot() {
        let guestToken = localStorage.getItem(config.storageKey);

        if (!guestToken) {
            const data = await api(config.startUrl, { locale: config.locale });
            guestToken = data.guest_token;
            localStorage.setItem(config.storageKey, guestToken);
            messagesEl.appendChild(bubble('assistant', config.labels.intro));
            return;
        }

        try {
            const response = await getJson(config.historyUrl, { guest_token: guestToken });

            if (!response.ok) throw new Error('history_unavailable');

            const data = response.body;

            if (!data.messages.length) {
                messagesEl.appendChild(bubble('assistant', config.labels.intro));
            } else {
                data.messages.forEach(renderMessage);
            }
            knownMessageCount = data.messages.length;

            if (data.status === 'handed_over') {
                showHandedOverBanner();
            }
            if (data.messages.some((message) => message.role === 'staff')) {
                setChatStatus(config.labels.statusReplied, 'replied');
            }
        } catch {
            localStorage.removeItem(config.storageKey);
            return boot();
        }

        scrollToBottom();
    }

    function showConnectionError() {
        statusBanner.textContent = root.dataset.labelConnectionError;
        statusBanner.classList.remove('hidden');
        messagesEl.appendChild(bubble('assistant', config.labels.intro));
    }

    /** Wipes this browser's conversation and starts a fresh one with a new guest token. */
    async function startNewChat() {
        if (!ready || busy) return;

        ready = false;
        stopListening({ send: false });
        stopPolling();
        localStorage.removeItem(config.storageKey);
        messagesEl.replaceChildren();
        handedOver = false;
        knownMessageCount = 0;
        statusBanner.classList.add('hidden');
        setChatStatus('');
        inputEl.value = '';
        setBusy(true);

        try {
            await boot();
            ready = true;
        } catch {
            showConnectionError();
        } finally {
            setBusy(false);
            scrollToBottom();
            if (ready) inputEl.focus();
        }
    }

    newChatButton?.addEventListener('click', startNewChat);

    /** Widens the panel on desktop; remembered across pages, ignored where storage is blocked. */
    const expandedKey = 'dearcoffee_chat_expanded';

    function setExpanded(expanded, { remember = true } = {}) {
        root.classList.toggle('is-expanded', expanded);
        const label = expanded ? config.labels.chatCollapse : config.labels.chatExpand;
        expandButton?.setAttribute('aria-pressed', String(expanded));
        expandButton?.setAttribute('aria-label', label);
        expandButton?.setAttribute('title', label);

        if (!remember) return;

        try {
            localStorage.setItem(expandedKey, expanded ? '1' : '0');
        } catch { /* the preference just is not remembered */ }
    }

    expandButton?.addEventListener('click', () => {
        setExpanded(!root.classList.contains('is-expanded'));
        scrollToBottom();
    });

    try {
        if (localStorage.getItem(expandedKey) === '1') setExpanded(true, { remember: false });
    } catch { /* storage blocked */ }

    /**
     * Voice input through the browser's speech recognition (no server round
     * trip for audio). The spoken question fills the input as it is heard and
     * is sent as soon as the guest stops talking.
     */
    const SpeechRecognitionApi = window.SpeechRecognition || window.webkitSpeechRecognition;
    const speechLocales = { ja: 'ja-JP', en: 'en-US', id: 'id-ID' };

    function setListening(listening) {
        if (!micButton) return;

        const label = listening ? config.labels.voiceStop : config.labels.voiceStart;
        micButton.classList.toggle('is-listening', listening);
        micButton.setAttribute('aria-pressed', String(listening));
        micButton.setAttribute('aria-label', label);
        micButton.title = label;
        inputEl.placeholder = listening ? config.labels.voiceListening : config.labels.placeholder;
    }

    /** Stops listening; with `send: false` whatever was heard so far is thrown away. */
    function stopListening({ send = true } = {}) {
        if (!recognition) return;

        if (send) {
            recognition.stop();
            return;
        }

        recognition.discarded = true;
        recognition.abort();
    }

    function startListening() {
        if (!SpeechRecognitionApi || recognition || !ready || busy || handedOver) return;
        const session = new SpeechRecognitionApi();
        let transcript = '';
        let failed = false;

        session.lang = speechLocales[config.locale] || speechLocales.id;
        session.interimResults = true;
        session.continuous = false;

        session.addEventListener('result', (event) => {
            transcript = Array.from(event.results).map((result) => result[0].transcript).join('').trim();
            inputEl.value = transcript;
        });

        session.addEventListener('error', (event) => {
            failed = true;
            if (event.error !== 'not-allowed' && event.error !== 'service-not-allowed') return;

            setChatStatus(config.labels.voiceDenied, 'error');
            window.setTimeout(() => {
                if (chatStatus.textContent === config.labels.voiceDenied) setChatStatus('');
            }, 6000);
        });

        session.addEventListener('end', () => {
            if (recognition === session) {
                recognition = null;
                setListening(false);
            }

            if (session.discarded) {
                if (transcript) inputEl.value = '';
                return;
            }

            if (failed || !transcript || busy || handedOver) return;

            inputEl.value = '';
            sendMessage(transcript);
        });

        recognition = session;
        setListening(true);

        try {
            session.start();
        } catch {
            recognition = null;
            setListening(false);
        }
    }

    if (micButton && SpeechRecognitionApi) {
        micButton.hidden = false;
        micButton.addEventListener('click', () => (recognition ? stopListening() : startListening()));
    }

    formEl.addEventListener('submit', (event) => {
        event.preventDefault();
        if (!ready || busy || handedOver || !inputEl.value.trim()) return;
        const text = inputEl.value;
        inputEl.value = '';
        sendMessage(text);
    });

    // Quick-start buttons on a scene — the same topics as the in-chat menu,
    // always visible up front so guests see what the AI can do immediately.
    document.querySelectorAll('[data-hero-quick-message]').forEach((button) => {
        button.addEventListener('click', () => {
            openPanel();
            sendMessage(button.dataset.heroQuickMessage);
        });
    });

    // A menu pick in the same scene: the barista answers right where the guest stands.
    window.addEventListener('barista:ask', (event) => sendMessage(event.detail.message));

    setBusy(true);
    boot().then(() => {
        ready = true;
        scrollToBottom();
    }).catch(showConnectionError).finally(() => {
        setBusy(false);

        // The guest chose this topic from the menu on the previous scene:
        // let the new scene settle for a beat, then carry on the conversation.
        // Where the chat would cover the screen they asked to see, it stays closed.
        const topic = window.takePendingBaristaTopic?.();
        if (topic && ready && isDocked()) window.setTimeout(() => sendMessage(topic), 650);
    });
}

document.addEventListener('DOMContentLoaded', initBarista);

function initDetailGallery() {
    document.querySelectorAll('[data-detail-gallery]').forEach((gallery) => {
        const main = gallery.querySelector('[data-detail-gallery-main]');
        const thumbs = [...gallery.querySelectorAll('[data-detail-thumb]')];
        if (!main) return;

        thumbs.forEach((thumb) => {
            thumb.addEventListener('click', () => {
                main.src = thumb.dataset.src;
                main.alt = thumb.dataset.alt || '';
                thumbs.forEach((other) => other.toggleAttribute('aria-current', other === thumb));
            });
        });
    });
}

document.addEventListener('DOMContentLoaded', initDetailGallery);
