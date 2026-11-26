<?php

class ProfileController extends Controller
{
    /**
     * Show the Edit Profile page for the logged-in user.
     */
    public function edit(): void
    {
        requireLogin();

        $user = (new User())->findById((int) currentUserId());
        if (!$user) {
            Session::flash('error', 'User record not found.');
            redirectTo('dashboard');
        }

        $this->view('profile/edit', [
            'pageTitle' => 'Edit Profile',
            'user' => $user
        ]);
    }

    /**
     * Process profile update including optional profile photo and password.
     */
    public function update(): void
    {
        requireLogin();

        $userId = (int) currentUserId();
        $userModel = new User();
        $currentUser = $userModel->findById($userId);

        if (!$currentUser) {
            Session::flash('error', 'User record not found.');
            redirectTo('dashboard');
        }

        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $mobileNumber = trim($_POST['mobile_number'] ?? '');
        $gender = trim($_POST['gender'] ?? '');
        $dateOfJoining = trim($_POST['date_of_joining'] ?? '');
        $dateOfBirth = trim($_POST['date_of_birth'] ?? '');
        $category = trim($_POST['category'] ?? 'STAFF');
        $department = trim($_POST['department'] ?? '');
        $studyYear = trim($_POST['study_year'] ?? '');
        $newPassword = $_POST['password'] ?? '';
        $confirmPassword = $_POST['password_confirmation'] ?? '';

        if (strlen($name) < 2) {
            Session::flash('error', 'Full name must be at least 2 characters.');
            redirectTo('profile');
        }

        if (!isValidEmail($email)) {
            Session::flash('error', 'Please enter a valid email address.');
            redirectTo('profile');
        }

        $existing = $userModel->findByEmail($email);
        if ($existing && (int) $existing['id'] !== $userId) {
            Session::flash('error', 'That email address is already used by another account.');
            redirectTo('profile');
        }

        if ($gender !== '' && !in_array($gender, ['MALE', 'FEMALE', 'OTHER'], true)) {
            Session::flash('error', 'Invalid gender selection.');
            redirectTo('profile');
        }

        if (!in_array($category, ['STUDENT', 'STAFF'], true)) {
            $category = 'STAFF';
        }

        if ($category === 'STUDENT') {
            if ($department === '' || $studyYear === '') {
                Session::flash('error', 'Department and Current Year of Study are required for Student category.');
                redirectTo('profile');
            }
        } else {
            $department = null;
            $studyYear = null;
        }

        if ($newPassword !== '') {
            if (strlen($newPassword) < 6) {
                Session::flash('error', 'New password must be at least 6 characters.');
                redirectTo('profile');
            }
            if ($newPassword !== $confirmPassword) {
                Session::flash('error', 'New password and confirmation do not match.');
                redirectTo('profile');
            }
        }

        $photoFilename = null;
        if (!empty($_FILES['profile_photo']['name']) && $_FILES['profile_photo']['error'] === UPLOAD_ERR_OK) {
            $tmpName = $_FILES['profile_photo']['tmp_name'];
            $size = (int) $_FILES['profile_photo']['size'];
            $ext = strtolower(pathinfo($_FILES['profile_photo']['name'], PATHINFO_EXTENSION));
            $allowedExt = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

            if (!in_array($ext, $allowedExt, true)) {
                Session::flash('error', 'Profile photo must be JPG, PNG, GIF, or WEBP.');
                redirectTo('profile');
            }

            if ($size > 3 * 1024 * 1024) {
                Session::flash('error', 'Profile photo must be 3 MB or smaller.');
                redirectTo('profile');
            }

            $uploadDir = PUBLIC_PATH . '/assets/uploads/profiles';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0775, true);
            }

            $photoFilename = 'user_' . $userId . '_' . time() . '.' . $ext;
            $destPath = $uploadDir . '/' . $photoFilename;

            if (!move_uploaded_file($tmpName, $destPath)) {
                Session::flash('error', 'Failed to save uploaded profile photo.');
                redirectTo('profile');
            }

            if (!empty($currentUser['profile_photo'])) {
                $oldPath = $uploadDir . '/' . $currentUser['profile_photo'];
                if (is_file($oldPath)) {
                    @unlink($oldPath);
                }
            }
        }

        $userModel->updateProfile($userId, [
            'name' => $name,
            'email' => $email,
            'mobile_number' => $mobileNumber !== '' ? $mobileNumber : null,
            'gender' => $gender !== '' ? $gender : null,
            'date_of_joining' => $dateOfJoining !== '' ? $dateOfJoining : null,
            'date_of_birth' => $dateOfBirth !== '' ? $dateOfBirth : null,
            'category' => $category,
            'department' => $department,
            'study_year' => $studyYear,
            'profile_photo' => $photoFilename,
            'password' => $newPassword !== '' ? $newPassword : null,
        ]);

        Auth::refreshUser();

        Session::flash('success', 'Your profile has been updated successfully.');
        redirectTo('profile');
    }
}
