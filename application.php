<?php
$pageTitle = 'Sample Enquiry | Aster Card Demo';
$types = [
    'Card Protection Plan', 'Credit Card Service Enquiry', 'Rewards & Cashback Enquiry',
    'Card Limit Upgrade Enquiry', 'Card Application Assistance', 'Transaction Enquiry', 'Other',
];
$selected = $_POST['topic'] ?? $_GET['type'] ?? '';
$validTopic = in_array($selected, $types, true);
$submitted = $_SERVER['REQUEST_METHOD'] === 'POST';
if ($submitted && !$validTopic) {
    http_response_code(422);
}
require __DIR__ . '/includes/header.php';
?>
<section class="portal-hero">
    <div class="container">
        <a href="index.php" class="portal-back">← Back to Home</a>
        <div class="portal-title">
            <div><span>ASTER CARD DEMO</span><h1>Sample Enquiry</h1></div>
        </div>
    </div>
</section>
<section class="application-area">
    <div class="container narrow-container">
        <div class="card p-4">
            <?php if ($submitted && $validTopic): ?>
                <div class="alert alert-success" role="status">
                    Sample enquiry completed for <?= h($selected) ?>.
                    <strong>Demo reference <?= h('DEMO-' . strtoupper(bin2hex(random_bytes(4)))) ?></strong>
                </div>
            <?php elseif ($submitted): ?>
                <div class="alert alert-danger" role="alert">Choose a sample enquiry topic.</div>
            <?php endif; ?>
            <form action="application.php" method="post">
                <label for="topic" class="form-label">Sample enquiry topic</label>
                <select class="form-select mb-3" id="topic" name="topic" required>
                    <option value="">Choose a topic</option>
                    <?php foreach ($types as $type): ?>
                        <option value="<?= h($type) ?>" <?= $selected === $type ? 'selected' : '' ?>><?= h($type) ?></option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="btn btn-primary">Run sample enquiry</button>
            </form>
        </div>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
