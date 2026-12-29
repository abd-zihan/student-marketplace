<?php require __DIR__ . '/partials/page_start.php'; ?>
<p>Status: <strong><?= e($verification && $verification['document'] !== '' ? ucfirst($verification['status']) : 'Not submitted') ?></strong></p>
<p>New accounts must be approved by an admin before buying or selling. Existing accounts without a verification record keep their previous access.</p>
<?php if (!$verification || $verification['document'] === '' || $verification['status'] === 'rejected') { ?>
    <form method="post" enctype="multipart/form-data">
        <?php csrf_field(); ?>
        <label for="institution">Institution</label>
        <input id="institution" name="institution" required maxlength="150">
        <label for="student_id">Student ID</label>
        <input id="student_id" name="student_id" required maxlength="80">
        <label for="document">Student card / institution document (JPG or PNG, max 2 MB)</label>
        <input id="document" type="file" name="document" accept="image/jpeg,image/png" required>
        <p>Only upload the relevant student document. Admin can review it.</p>
        <button>Submit for verification</button>
    </form>
<?php } ?>
<?php require __DIR__ . '/partials/page_end.php'; ?>
