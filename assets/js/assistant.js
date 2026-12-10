(() => {
  const log = document.getElementById('chatLog');
  const form = document.getElementById('chatForm');
  if (!log || !form) return;                       // assistant not configured
  const input = document.getElementById('chatInput');
  const sendBtn = document.getElementById('chatSend');
  const API = BASE + '/api/assistant.php';         // BASE and post() come from script.js

  const el = (tag, cls, text) => { const n = document.createElement(tag); if (cls) n.className = cls; if (text !== undefined) n.textContent = text; return n; };
  const money = n => '৳ ' + Number(n).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
  const scrollDown = () => { log.scrollTop = log.scrollHeight; };

  // Messages are inserted with textContent, never innerHTML, so AI text can't inject HTML.
  function addBubble(role, text, copyable = true) {
    const b = el('div', 'bubble ' + (role === 'user' ? 'user' : 'bot'));
    b.appendChild(el('div', '', text));
    if (role !== 'user' && copyable) {
      const c = el('button', 'copy-btn', 'Copy');
      c.type = 'button';
      c.onclick = async () => {
        try { await navigator.clipboard.writeText(text); c.textContent = 'Copied'; } catch { c.textContent = 'Press Cmd+C'; }
        setTimeout(() => (c.textContent = 'Copy'), 1500);
      };
      b.appendChild(c);
    }
    log.appendChild(b);
  }

  function addProposal(p) {
    const box = el('div', 'proposal');
    box.appendChild(el('div', 'fw-bold mb-1', 'Record this repayment?'));
    box.appendChild(el('div', '', money(p.amount) + ' via ' + p.method));
    box.appendChild(el('div', 'text-body-secondary small', p.contact + ' · ' + p.description));
    box.appendChild(el('div', 'text-body-secondary small mb-2', 'Outstanding after: ' + money(p.outstanding_after)));
    const ok = el('button', 'btn btn-sm btn-primary me-2', 'Confirm');
    const no = el('button', 'btn btn-sm btn-outline-primary', 'Dismiss');
    const msg = el('div', 'small mt-2');
    ok.onclick = async () => {
      ok.disabled = no.disabled = true;
      const r = await post(API, { action: 'confirm', id: p.id });
      msg.textContent = r.message || (r.ok ? 'Done.' : 'Something went wrong.');
      ok.remove(); no.remove();
    };
    no.onclick = async () => { await post(API, { action: 'dismiss', id: p.id }); box.remove(); };
    box.append(ok, no, msg);
    log.appendChild(box);
  }

  async function send(text) {
    text = text.trim();
    if (!text) return;
    addBubble('user', text);
    input.value = '';
    sendBtn.disabled = input.disabled = true;
    const typing = el('div', 'bubble bot');
    typing.innerHTML = '<span class="typing"><i></i><i></i><i></i></span>';   // static markup, no user text
    log.appendChild(typing);
    scrollDown();

    const r = await post(API, { action: 'ask', message: text });
    typing.remove();
    if (r.ok) { addBubble('bot', r.text); (r.proposals || []).forEach(addProposal); }
    else addBubble('bot', r.message || 'Something went wrong, try again.', false);
    sendBtn.disabled = input.disabled = false;
    input.focus();
    scrollDown();
  }

  form.addEventListener('submit', e => { e.preventDefault(); send(input.value); });
  document.querySelectorAll('.chip').forEach(c => c.addEventListener('click', () => send(c.dataset.q)));
  document.getElementById('newChat')?.addEventListener('click', async () => { await post(API, { action: 'clear' }); location.reload(); });

  // draw the saved conversation on page load
  if (INITIAL.messages.length === 0) {
    addBubble('bot', "Hi! I can look up your debts, find what's overdue and draft reminder messages. If you ask me to record a payment, I'll show a card and you press Confirm.", false);
  } else {
    INITIAL.messages.forEach(m => { addBubble(m.role === 'user' ? 'user' : 'bot', m.text); (m.proposals || []).forEach(addProposal); });
  }
  scrollDown();
})();