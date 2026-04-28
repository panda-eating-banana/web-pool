<?php
require __DIR__ . '/includes/db.php';

$user_id = require_user_id();
$user = get_user($user_id);
if (!$user) {
    http_response_code(404);
    exit('User not found');
}

$experiences = get_list('experiences', $user_id);
$educations  = get_list('educations',  $user_id);
$skills      = get_list('skills',      $user_id);

$exp_skills_map = get_experience_skills_map(array_column($experiences, 'id'));

function fmt_date(?string $d, string $fallback = ''): string {
    if (!$d) return $fallback;
    $t = strtotime($d);
    return $t ? date('M Y', $t) : h($d);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= h($user['firstname'] . ' ' . $user['lastname']) ?> — Resume</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="view-mode">

<header class="topbar">
    <a href="index.php" class="brand">{ Web Pool }</a>
    <nav class="menu">
        <a href="#profile">Profile</a>
        <a href="#experience">Experience</a>
        <a href="#education">Education</a>
        <a href="#skills">Skills</a>
    </nav>
    <a class="btn btn-secondary" href="index.php">Home</a>
    <a class="btn" href="edit.php?user_id=<?= (int)$user_id ?>">Edit</a>
</header>

<main class="container">

    <section id="profile" class="card profile sticky-profile">
        <div class="section-head">
            <h2>Profile</h2>
            <button class="toggle" data-target="profile-body" aria-expanded="true">−</button>
        </div>
        <div class="section-body" id="profile-body">
            <div class="profile-grid">
                <?php if (!empty($user['picture'])): ?>
                    <img class="avatar" src="<?= h($user['picture']) ?>" alt="">
                <?php endif; ?>
                <div>
                    <h1><?= h($user['firstname'] . ' ' . $user['lastname']) ?></h1>
                    <p>
                        <a href="mailto:<?= h($user['email']) ?>"><?= h($user['email']) ?></a>
                    </p>
                    <p><?= h($user['phone']) ?></p>
                </div>
            </div>
        </div>
    </section>

    <section id="experience" class="card">
        <div class="section-head">
            <h2>Experience</h2>
            <button class="toggle" data-target="experience-body" aria-expanded="true">−</button>
        </div>
        <div class="section-body" id="experience-body">
            <ol class="timeline">
                <?php foreach ($experiences as $e): ?>
                    <li>
                        <h3><?= h($e['name']) ?></h3>
                        <p class="meta"><?= fmt_date($e['startdate']) ?> — <?= fmt_date($e['enddate'], 'Present') ?></p>
                        <p><?= h($e['description']) ?></p>
                        <?php $linked = $exp_skills_map[$e['id']] ?? []; ?>
                        <?php if ($linked): ?>
                            <div class="skill-tags">
                                <?php foreach ($linked as $s): ?>
                                    <span class="skill-tag"><?= h($s['name']) ?></span>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
                <?php if (!$experiences): ?><li class="empty">No experiences yet.</li><?php endif; ?>
            </ol>
        </div>
    </section>

    <section id="education" class="card">
        <div class="section-head">
            <h2>Education</h2>
            <button class="toggle" data-target="education-body" aria-expanded="true">−</button>
        </div>
        <div class="section-body" id="education-body">
            <ol class="timeline">
                <?php foreach ($educations as $e): ?>
                    <li>
                        <h3><?= h($e['name']) ?></h3>
                        <p class="meta"><?= fmt_date($e['startdate']) ?> — <?= fmt_date($e['enddate'], 'Present') ?></p>
                        <p><?= h($e['description']) ?></p>
                    </li>
                <?php endforeach; ?>
                <?php if (!$educations): ?><li class="empty">No education entries yet.</li><?php endif; ?>
            </ol>
        </div>
    </section>

    <section id="skills" class="card">
        <div class="section-head">
            <h2>Skills</h2>
            <button class="toggle" data-target="skills-body" aria-expanded="true">−</button>
        </div>
        <div class="section-body" id="skills-body">
            <?php
            $grouped = ['technical' => [], 'non-technical' => [], 'language' => []];
            foreach ($skills as $s) {
                $cat = $s['category'] ?? 'technical';
                if (!isset($grouped[$cat])) $grouped[$cat] = [];
                $grouped[$cat][] = $s;
            }
            $cat_titles = [
                'technical'     => 'Technical',
                'non-technical' => 'Non-technical',
                'language'      => 'Languages',
            ];
            $any = false;
            foreach ($cat_titles as $key => $title):
                if (empty($grouped[$key])) continue;
                $any = true; ?>
                <h3 class="skill-cat"><?= h($title) ?></h3>
                <ul class="skill-list">
                    <?php foreach ($grouped[$key] as $s): ?>
                        <li>
                            <span class="skill-name"><?= h($s['name']) ?></span>
                            <span class="skill-level level-<?= h(strtolower($s['level'] ?? '')) ?>"><?= h($s['level']) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endforeach; ?>
            <?php if (!$any): ?><p class="empty">No skills yet.</p><?php endif; ?>
        </div>
    </section>

</main>

<script src="assets/js/view.js"></script>
</body>
</html>
