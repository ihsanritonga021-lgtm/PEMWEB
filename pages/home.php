<?php
// You can edit these profile fields directly for this assignment.
$profile = [
    'name' => 'Ihsan Muzakki',
    'nim' => '0110225145',
    'major' => 'Teknik Informatika',
    'university' => 'STT Nurul Fikri',
    'photo_url' => 'https://via.placeholder.com/240x240.png?text=Profile+Photo',
];
?>

<div class="card shadow-sm">
    <div class="row g-0 align-items-center">
        <div class="col-md-4">
            <img
                src="uploads/profil.jpeg"
                class="img-fluid rounded-start-2"
                alt="Profile photo"
                style="object-fit: cover; height: 100%; min-height: 240px;"
            >
        </div>
        <div class="col-md-8">
            <div class="card-body">
                <h3 class="card-title mb-3"><?php echo htmlspecialchars($profile['name'], ENT_QUOTES, 'UTF-8'); ?></h3>

                <div class="row">
                    <div class="col-sm-6 mb-2">
                        <div class="text-muted">NIM</div>
                        <div class="fw-semibold"><?php echo htmlspecialchars($profile['nim'], ENT_QUOTES, 'UTF-8'); ?></div>
                    </div>
                    <div class="col-sm-6 mb-2">
                        <div class="text-muted">Major</div>
                        <div class="fw-semibold"><?php echo htmlspecialchars($profile['major'], ENT_QUOTES, 'UTF-8'); ?></div>
                    </div>
                    <div class="col-12 mb-2">
                        <div class="text-muted">University</div>
                        <div class="fw-semibold"><?php echo htmlspecialchars($profile['university'], ENT_QUOTES, 'UTF-8'); ?></div>
                    </div>
                </div>

                <div class="mt-3">
                    <a href="index.php?page=contact" class="btn btn-primary btn-sm">Contact Me</a>
                    <a href="index.php?page=about" class="btn btn-outline-primary btn-sm ms-2">About Me</a>
                </div>
            </div>
        </div>
    </div>
</div>

