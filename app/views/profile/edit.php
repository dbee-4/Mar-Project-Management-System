<?php
$error = Session::flash('error');
$success = Session::flash('success');
$photoUrl = !empty($user['profile_photo']) ? asset('uploads/profiles/' . $user['profile_photo']) : null;
?>
<div class="container-fluid py-3">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h1 class="h4 fw-bold text-dark mb-1">
                <i class="bi bi-person-circle text-primary me-2"></i>Edit My Profile
            </h1>
            <p class="text-muted small mb-0">Update your personal details, profile photo, and password.</p>
        </div>
        <span class="badge bg-primary-subtle text-primary px-3 py-2">
            Role: <?= htmlspecialchars(str_replace('_', ' ', $user['role'] ?? 'TRAINEE')) ?>
        </span>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-danger alert-dismissible fade show small" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i><?= htmlspecialchars($error) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="alert alert-success alert-dismissible fade show small" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i><?= htmlspecialchars($success) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <form method="POST" action="<?= url('/profile/update') ?>" enctype="multipart/form-data">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body text-center p-4">
                        <div class="mb-3">
                            <?php if ($photoUrl): ?>
                                <img id="photoPreview" src="<?= htmlspecialchars($photoUrl) ?>" alt="Profile Photo" class="rounded-circle object-fit-cover shadow-sm border" style="width: 130px; height: 130px;">
                            <?php else: ?>
                                <div id="photoInitial" class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center shadow-sm fw-bold" style="width: 130px; height: 130px; font-size: 2.75rem;">
                                    <?= strtoupper(substr($user['name'] ?? 'U', 0, 1)) ?>
                                </div>
                                <img id="photoPreview" src="" alt="Profile Photo" class="rounded-circle object-fit-cover shadow-sm border d-none" style="width: 130px; height: 130px;">
                            <?php endif; ?>
                        </div>
                        <h5 class="fw-bold mb-1"><?= htmlspecialchars($user['name']) ?></h5>
                        <p class="text-muted small mb-3"><?= htmlspecialchars($user['email']) ?></p>

                        <label for="profile_photo" class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-camera me-1"></i> Upload New Photo
                        </label>
                        <input type="file" id="profile_photo" name="profile_photo" class="d-none" accept="image/jpeg,image/png,image/gif,image/webp">
                        <div class="form-text mt-2">JPG, PNG, GIF, or WEBP (max 3 MB).</div>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4">
                        <h6 class="fw-bold text-dark mb-3">Personal &amp; Account Details</h6>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label small fw-semibold">Full Name <span class="text-danger">*</span></label>
                                <input type="text" id="name" name="name" class="form-control" value="<?= htmlspecialchars($user['name']) ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label for="email" class="form-label small fw-semibold">Email Address <span class="text-danger">*</span></label>
                                <input type="email" id="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label for="mobile_number" class="form-label small fw-semibold">Mobile Number</label>
                                <input type="tel" id="mobile_number" name="mobile_number" class="form-control" value="<?= htmlspecialchars($user['mobile_number'] ?? '') ?>">
                            </div>
                            <div class="col-md-6">
                                <label for="gender" class="form-label small fw-semibold">Gender</label>
                                <select id="gender" name="gender" class="form-select">
                                    <option value="">Select Gender</option>
                                    <option value="MALE" <?= (($user['gender'] ?? '') === 'MALE') ? 'selected' : '' ?>>Male</option>
                                    <option value="FEMALE" <?= (($user['gender'] ?? '') === 'FEMALE') ? 'selected' : '' ?>>Female</option>
                                    <option value="OTHER" <?= (($user['gender'] ?? '') === 'OTHER') ? 'selected' : '' ?>>Other</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="date_of_joining" class="form-label small fw-semibold">Date of Joining</label>
                                <input type="date" id="date_of_joining" name="date_of_joining" class="form-control" value="<?= htmlspecialchars($user['date_of_joining'] ?? '') ?>">
                            </div>
                            <div class="col-md-6">
                                <label for="date_of_birth" class="form-label small fw-semibold">Date of Birth</label>
                                <input type="date" id="date_of_birth" name="date_of_birth" class="form-control" value="<?= htmlspecialchars($user['date_of_birth'] ?? '') ?>">
                            </div>
                            <div class="col-md-4">
                                <label for="category" class="form-label small fw-semibold">Category</label>
                                <select id="category" name="category" class="form-select">
                                    <option value="STAFF" <?= (($user['category'] ?? 'STAFF') === 'STAFF') ? 'selected' : '' ?>>Staff</option>
                                    <option value="STUDENT" <?= (($user['category'] ?? '') === 'STUDENT') ? 'selected' : '' ?>>Student</option>
                                </select>
                            </div>
                            <div class="col-md-4 student-field <?= (($user['category'] ?? '') === 'STUDENT') ? '' : 'd-none' ?>">
                                <label for="department" class="form-label small fw-semibold">Department <span class="text-danger">*</span></label>
                                <input type="text" id="department" name="department" class="form-control" value="<?= htmlspecialchars($user['department'] ?? '') ?>">
                            </div>
                            <div class="col-md-4 student-field <?= (($user['category'] ?? '') === 'STUDENT') ? '' : 'd-none' ?>">
                                <label for="study_year" class="form-label small fw-semibold">Current Year of Study <span class="text-danger">*</span></label>
                                <select id="study_year" name="study_year" class="form-select">
                                    <option value="">Select Year</option>
                                    <?php foreach (['1st Year', '2nd Year', '3rd Year', '4th Year'] as $yr): ?>
                                        <option value="<?= $yr ?>" <?= (($user['study_year'] ?? '') === $yr) ? 'selected' : '' ?>><?= $yr ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <hr class="my-4">
                        <h6 class="fw-bold text-dark mb-3">Change Password <span class="text-muted fw-normal small">(Leave blank to keep current)</span></h6>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="password" class="form-label small fw-semibold">New Password</label>
                                <input type="password" id="password" name="password" class="form-control" placeholder="Min 6 characters" autocomplete="new-password">
                            </div>
                            <div class="col-md-6">
                                <label for="password_confirmation" class="form-label small fw-semibold">Confirm New Password</label>
                                <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" placeholder="Re-type password" autocomplete="new-password">
                            </div>
                        </div>

                        <div class="mt-4 d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="bi bi-check2-circle me-1"></i> Save Profile Changes
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const categoryEl = document.getElementById('category');
    const studentFields = document.querySelectorAll('.student-field');
    const deptEl = document.getElementById('department');
    const yearEl = document.getElementById('study_year');
    const photoInput = document.getElementById('profile_photo');
    const photoPreview = document.getElementById('photoPreview');
    const photoInitial = document.getElementById('photoInitial');

    function toggleStudent() {
        const isStudent = categoryEl.value === 'STUDENT';
        studentFields.forEach(el => el.classList.toggle('d-none', !isStudent));
        deptEl.required = isStudent;
        yearEl.required = isStudent;
    }

    categoryEl.addEventListener('change', toggleStudent);
    toggleStudent();

    photoInput.addEventListener('change', function (e) {
        const file = e.target.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = function (ev) {
            photoPreview.src = ev.target.result;
            photoPreview.classList.remove('d-none');
            if (photoInitial) photoInitial.classList.add('d-none');
        };
        reader.readAsDataURL(file);
    });
});
</script>
