<?php
require 'includes/bootstrap.php';
require_login();
$ready = Assistant::configured();
$title = 'Assistant';
$extraScripts = $ready
  ? '<script>const INITIAL=' . json_encode(Assistant::state(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_INVALID_UTF8_SUBSTITUTE) . ';</script>'
    . '<script src="' . BASE_URL . '/assets/js/assistant.js?v=' . filemtime(__DIR__ . '/assets/js/assistant.js') . '"></script>'
  : '';
require 'includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
  <div>
    <h2 class="mb-0">Assistant</h2>
    <div class="text-body-secondary small">Ask about your debts. It looks things up and drafts messages. It can only record a repayment if you press Confirm.</div>
  </div>
  <?php if ($ready): ?><button id="newChat" class="btn btn-sm btn-outline-primary"><i class="bi bi-plus-lg"></i> New chat</button><?php endif; ?>
</div>

<?php if (!$ready): ?>
  <div class="card"><div class="card-body">
    <h5>The assistant isn't set up yet</h5>
    <p class="mb-0 text-body-secondary">Add your API key to <code>config/secrets.php</code> (the <code>anthropic</code> section), then reload this page.</p>
  </div></div>
<?php else: ?>
  <div class="chat">
    <div id="chatLog" class="chat-log" aria-live="polite"></div>
    <div class="chips">
      <button type="button" class="chip" data-q="How much am I owed and how much do I owe?">Totals</button>
      <button type="button" class="chip" data-q="Which debts are overdue?">What's overdue?</button>
      <button type="button" class="chip" data-q="Who owes me the most money?">Who owes me most?</button>
      <button type="button" class="chip" data-q="Draft a polite reminder for my most overdue debt that someone owes me.">Draft a reminder</button>
    </div>
    <form id="chatForm" class="chat-form" autocomplete="off">
      <input id="chatInput" class="form-control" maxlength="500" placeholder="Ask about your debts…" required>
      <button id="chatSend" class="btn btn-primary" aria-label="Send"><i class="bi bi-send-fill"></i></button>
    </form>
  </div>
<?php endif; ?>
<?php require 'includes/footer.php'; ?>