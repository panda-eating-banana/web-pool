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
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit — <?= h($user['firstname'] . ' ' . $user['lastname']) ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="edit-mode" data-user-id="<?= (int)$user_id ?>">

<header class="topbar">
    <a href="index.php" class="brand">{ Web Pool }</a>
    <nav class="menu">
        <a href="#profile">Profile</a>
        <a href="#experience">Experience</a>
        <a href="#education">Education</a>
        <a href="#skills">Skills</a>
    </nav>
    <a class="btn btn-secondary" href="index.php">Home</a>
    <a class="btn" href="view.php?user_id=<?= (int)$user_id ?>">View</a>
</header>

<main class="container">

    <section id="profile" class="card">
        <div class="section-head"><h2>Profile</h2></div>
        <form class="section-body" data-form="profile">
            <div class="form-grid">
                <label>First name <input name="firstname" value="<?= h($user['firstname']) ?>"></label>
                <label>Last name  <input name="lastname"  value="<?= h($user['lastname']) ?>"></label>
                <label>Email      <input name="email" type="email" value="<?= h($user['email']) ?>"></label>
                <label>Phone      <input name="phone" value="<?= h($user['phone']) ?>"></label>
                <label class="full">Picture URL <input name="picture" value="<?= h($user['picture']) ?>"></label>
            </div>
            <button type="submit" class="btn">Save profile</button>
        </form>
    </section>

    <?php
    $sections = [
        ['key' => 'experiences', 'title' => 'Experience', 'anchor' => 'experience', 'items' => $experiences, 'kind' => 'experience'],
        ['key' => 'educations',  'title' => 'Education',  'anchor' => 'education',  'items' => $educations,  'kind' => 'education'],
        ['key' => 'skills',      'title' => 'Skills',     'anchor' => 'skills',     'items' => $skills,      'kind' => 'skill'],
    ];
    foreach ($sections as $sec): ?>
        <section id="<?= h($sec['anchor']) ?>" class="card" data-section="<?= h($sec['key']) ?>">
            <div class="section-head">
                <h2><?= h($sec['title']) ?></h2>
                <button class="btn btn-add" data-action="add" data-kind="<?= h($sec['kind']) ?>">+ Add</button>
            </div>
            <div class="section-body" data-list>
                <?php foreach ($sec['items'] as $item): ?>
                    <?php if ($sec['kind'] === 'experience' || $sec['kind'] === 'education'): ?>
                        <form class="entry" data-id="<?= (int)$item['id'] ?>">
                            <div class="form-grid">
                                <label class="full">Name <input name="name" value="<?= h($item['name']) ?>"></label>
                                <label class="full">Description <input name="description" value="<?= h($item['description']) ?>"></label>
                                <label>Start <input name="startdate" type="date" value="<?= h($item['startdate']) ?>"></label>
                                <label>End   <input name="enddate"   type="date" value="<?= h($item['enddate']) ?>"></label>
                                <?php if ($sec['kind'] === 'experience'):
                                    $linked_ids = array_column($exp_skills_map[$item['id']] ?? [], 'id'); ?>
                                    <div class="field full">
                                        <span class="field-title">Skills used</span>
                                        <div class="skill-picker">
                                            <?php foreach ($skills as $s): ?>
                                                <label class="skill-chip">
                                                    <input type="checkbox" name="skill_ids[]" value="<?= (int)$s['id'] ?>" <?= in_array($s['id'], $linked_ids) ? 'checked' : '' ?>>
                                                    <?= h($s['name']) ?>
                                                </label>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="entry-actions">
                                <button type="submit" class="btn">Save</button>
                                <button type="button" class="btn btn-danger" data-action="delete">Delete</button>
                            </div>
                        </form>
                    <?php else: ?>
                        <form class="entry" data-id="<?= (int)$item['id'] ?>">
                            <div class="form-grid">
                                <label>Name <input name="name" list="skill-suggestions" value="<?= h($item['name']) ?>"></label>
                                <label>Category
                                    <select name="category">
                                        <?php foreach (['technical','non-technical','language'] as $cat): ?>
                                            <option value="<?= $cat ?>" <?= ($item['category'] ?? 'technical') === $cat ? 'selected' : '' ?>><?= $cat ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </label>
                                <div class="field full">
                                    <span class="field-title">Level</span>
                                    <div class="radio-options">
                                        <?php foreach (['beginner','proficient','expert'] as $lvl): ?>
                                            <label class="radio">
                                                <input type="radio" name="level" value="<?= $lvl ?>" <?= ($item['level'] ?? '') === $lvl ? 'checked' : '' ?>>
                                                <?= $lvl ?>
                                            </label>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            </div>
                            <div class="entry-actions">
                                <button type="submit" class="btn">Save</button>
                                <button type="button" class="btn btn-danger" data-action="delete">Delete</button>
                            </div>
                        </form>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endforeach; ?>

</main>

<template id="tpl-experience">
    <form class="entry is-new">
        <div class="form-grid">
            <label class="full">Name <input name="name"></label>
            <label class="full">Description <input name="description"></label>
            <label>Start <input name="startdate" type="date"></label>
            <label>End   <input name="enddate"   type="date"></label>
            <div class="field full">
                <span class="field-title">Skills used</span>
                <div class="skill-picker">
                    <?php foreach ($skills as $s): ?>
                        <label class="skill-chip">
                            <input type="checkbox" name="skill_ids[]" value="<?= (int)$s['id'] ?>">
                            <?= h($s['name']) ?>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <div class="entry-actions">
            <button type="submit" class="btn">Save</button>
            <button type="button" class="btn btn-danger" data-action="delete">Delete</button>
        </div>
    </form>
</template>

<template id="tpl-education">
    <form class="entry is-new">
        <div class="form-grid">
            <label class="full">Name <input name="name"></label>
            <label class="full">Description <input name="description"></label>
            <label>Start <input name="startdate" type="date"></label>
            <label>End   <input name="enddate"   type="date"></label>
        </div>
        <div class="entry-actions">
            <button type="submit" class="btn">Save</button>
            <button type="button" class="btn btn-danger" data-action="delete">Delete</button>
        </div>
    </form>
</template>

<template id="tpl-skill">
    <form class="entry is-new">
        <div class="form-grid">
            <label>Name <input name="name" list="skill-suggestions"></label>
            <label>Category
                <select name="category">
                    <option value="technical">technical</option>
                    <option value="non-technical">non-technical</option>
                    <option value="language">language</option>
                </select>
            </label>
            <div class="field full">
                <span class="field-title">Level</span>
                <div class="radio-options">
                    <label class="radio"><input type="radio" name="level" value="beginner" checked> beginner</label>
                    <label class="radio"><input type="radio" name="level" value="proficient"> proficient</label>
                    <label class="radio"><input type="radio" name="level" value="expert"> expert</label>
                </div>
            </div>
        </div>
        <div class="entry-actions">
            <button type="submit" class="btn">Save</button>
            <button type="button" class="btn btn-danger" data-action="delete">Delete</button>
        </div>
    </form>
</template>

<datalist id="skill-suggestions">
    <option>JavaScript</option>
    <option>TypeScript</option>
    <option>HTML</option>
    <option>CSS</option>
    <option>PHP</option>
    <option>Python</option>
    <option>Java</option>
    <option>C</option>
    <option>C++</option>
    <option>MySQL</option>
    <option>PostgreSQL</option>
    <option>Docker</option>
    <option>Git</option>
    <option>Linux</option>
    <option>React</option>
    <option>Vue</option>
    <option>Node.js</option>
    <option>English</option>
    <option>French</option>
    <option>Spanish</option>
    <option>Communication</option>
    <option>Teamwork</option>
    <option>Problem solving</option>
    <option>Leadership</option>
</datalist>

<div id="toast" class="toast" hidden></div>

<script src="assets/js/edit.js"></script>
</body>
</html>
