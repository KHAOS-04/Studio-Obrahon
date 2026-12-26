<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/partials.php';
require_once __DIR__ . '/config/database.php';

/* ==========================================================================
   Project inquiry (#inquiry). No database table: inquiries are only mailed
   when config/mail.php exists and sets MAIL_ENABLED = true. Otherwise the
   form validates and says honestly that nothing was sent.
   ========================================================================== */

const INQUIRY_NOT_SURE = 'not-sure';

if (is_file(__DIR__ . '/config/mail.php')) {
    require_once __DIR__ . '/config/mail.php';
}
$mailEnabled = defined('MAIL_ENABLED') && MAIL_ENABLED === true && defined('MAIL_TO') && MAIL_TO !== '';

$requirementOptions = [];
foreach (categories() as $slug => $category) {
    $requirementOptions[$slug] = $category['name'];
}
$requirementOptions[INQUIRY_NOT_SURE] = 'Not sure yet';

$values = ['full_name' => '', 'email' => '', 'business' => '', 'requirement' => '', 'description' => ''];
$errors = [];

// Prefill from "Ask about this design" (?product=<name>)
$productParam = isset($_GET['product']) && is_string($_GET['product']) ? trim($_GET['product']) : '';
if ($productParam !== '' && mb_strlen($productParam) <= 255) {
    $values['description'] = "I'm interested in something like: {$productParam}.";

    $stmt = db()->prepare('SELECT category FROM products WHERE product_name = ? LIMIT 1');
    $stmt->execute([$productParam]);
    $productCategory = $stmt->fetchColumn();
    if (is_string($productCategory)) {
        $values['requirement'] = category_slug_by_name($productCategory) ?? '';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (array_keys($values) as $field) {
        $values[$field] = trim(str_replace("\r\n", "\n", (string) ($_POST[$field] ?? '')));
    }

    if (!csrf_check()) {
        $errors['form'] = 'This form was open too long and its security check expired. Please press Send again.';
    }

    $nameLength = mb_strlen($values['full_name']);
    if ($nameLength < 2 || $nameLength > 100) {
        $errors['full_name'] = 'Enter your full name (2 to 100 characters).';
    }

    if ($values['email'] === '' || filter_var($values['email'], FILTER_VALIDATE_EMAIL) === false || mb_strlen($values['email']) > 254) {
        $errors['email'] = 'Enter a valid email address, for example name@example.com.';
    }

    if (mb_strlen($values['business']) > 150) {
        $errors['business'] = 'Keep the business or brand name to 150 characters or fewer.';
    }

    if (!array_key_exists($values['requirement'], $requirementOptions)) {
        $errors['requirement'] = 'Choose a packaging requirement, or "Not sure yet".';
    }

    $descLength = mb_strlen($values['description']);
    if ($descLength < 20) {
        $errors['description'] = "Describe your project in at least 20 characters (you have {$descLength}).";
    } elseif ($descLength > 2000) {
        $errors['description'] = "Keep the description to 2000 characters or fewer (you have {$descLength}).";
    }

    if (!$errors) {
        $sent = false;

        if ($mailEnabled) {
            // Header-injection safe: validated email; CR/LF stripped from header values
            $clean = static fn (string $s): string => str_replace(["\r", "\n"], ' ', $s);
            $body = "New project inquiry from the Studio OBRAHON website\n\n"
                . 'Full name: ' . $values['full_name'] . "\n"
                . 'Email: ' . $values['email'] . "\n"
                . 'Business or brand: ' . ($values['business'] !== '' ? $values['business'] : '(not given)') . "\n"
                . 'Packaging requirement: ' . $requirementOptions[$values['requirement']] . "\n\n"
                . $values['description'] . "\n";
            $headers = 'Reply-To: ' . $clean($values['email']) . "\r\n"
                . "Content-Type: text/plain; charset=UTF-8\r\n";
            $sent = mail((string) MAIL_TO, 'Project inquiry: ' . $clean($values['full_name']), $body, $headers);
        }

        $_SESSION['inquiry_result'] = [
            'name'      => $values['full_name'],
            'sent'      => $sent,
            'attempted' => $mailEnabled,
        ];
        redirect(base_path('studio.php#inquiry'));
    }
}

// One-time result after the redirect (POST/redirect/GET)
$result = $_SESSION['inquiry_result'] ?? null;
unset($_SESSION['inquiry_result']);

$process = content('process');
$pricing = content('pricing');

/* About collage (restyle Stage 3): two product photos from the database,
   featured first. Decorative here (alt=""), never hardcoded rows. */
$stmt = db()->prepare(
    'SELECT image
       FROM products
      ORDER BY is_featured DESC, updated_at DESC, id DESC
      LIMIT 2'
);
$stmt->execute();
$collage = $stmt->fetchAll(PDO::FETCH_COLUMN);

$pageTitle       = 'Studio';
$pageKey         = 'studio';
$pageDescription = 'About Studio OBRAHON, a packaging studio from Kalibo, Aklan: who we work with, our services, creative process, indicative pricing and project inquiries.';

$fieldLabels = [
    'form'        => 'Form',
    'full_name'   => 'Full Name',
    'email'       => 'Email Address',
    'business'    => 'Business or Brand Name',
    'requirement' => 'Packaging Requirement',
    'description' => 'Project Description',
];

$aria = static function (string $field, bool $hasHint = false) use ($errors): string {
    $ids = $hasHint ? [$field . '-hint'] : [];
    if (isset($errors[$field])) {
        $ids[] = $field . '-error';
    }

    return ($ids ? ' aria-describedby="' . implode(' ', $ids) . '"' : '')
        . (isset($errors[$field]) ? ' aria-invalid="true"' : '');
};
$fieldError = static function (string $field) use ($errors): string {
    return isset($errors[$field])
        ? '<p class="field__error" id="' . $field . '-error"><span class="visually-hidden">Error: </span>' . e($errors[$field]) . '</p>'
        : '';
};

require __DIR__ . '/includes/header.php';
?>

<!-- 1. About: "Who packed this?" -->
<section class="section page-intro about" aria-labelledby="about-title">
    <div class="container about__grid">
        <div>
            <p class="eyebrow page-intro__eyebrow">Creative packaging &amp; branding studio &middot; Kalibo, Aklan</p>
            <!-- Proposal §5, Page 03: "About Studio OBRAHON" -->
            <div class="deco-anchor">
                <h1 class="display-hero page-intro__title" id="about-title" data-split>About Studio OBRAHON</h1>
                <?= render_deco('label-aqua', 'Made in Kalibo', 'deco--below-r deco--extra', 5) ?>
            </div>
        </div>
        <div class="about__body">
            <p class="lead">
                Studio OBRAHON is a creative packaging and branding studio based in Kalibo, Aklan, Philippines.
                We use modern art, illustrations, typography and branding to make products more noticeable and memorable.
            </p>
            <h2 class="eyebrow about__chips-title" id="audience-title">Who we work with</h2>
            <ul class="chips" role="list" aria-labelledby="audience-title">
                <?php foreach (content('audience') as $i => $audience): ?>
                    <?php $rotation = [-4, 3, -2, 5][$i % 4]; ?>
                    <li class="sticker sticker--<?= ['white', 'aqua', 'violet', 'white'][$i % 4] ?> chip" style="--r: <?= $rotation ?>deg" data-r="<?= $rotation ?>" data-sticker><?= e($audience) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>

        <?php if ($collage): ?>
            <!-- Collage: oversized type, two product photos (database) and stickers. Decorative. -->
            <div class="about__collage" aria-hidden="true">
                <p class="about__shout">Who packed this?</p>
                <?php foreach ($collage as $n => $image): ?>
                    <img class="about__photo about__photo--<?= $n === 0 ? 'a' : 'b' ?>" src="<?= e(base_path((string) $image)) ?>"
                         <?= image_size_attrs((string) $image) ?> alt="" loading="lazy" decoding="async">
                <?php endforeach; ?>
                <?= render_deco('label-orange', 'Custom made', 'about__deco about__deco--a deco--extra', -7) ?>
                <?= render_deco('stamp', 'Kalibo, Aklan', 'about__deco about__deco--b', 8) ?>
                <?= render_deco('tape', 'Studio OBRAHON', 'about__deco about__deco--c deco--extra', -3) ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- 2. Services: "What we put inside" -->
<section class="section section--white services" aria-labelledby="studio-services-title">
    <div class="container">
        <div class="section-head">
            <div class="deco-anchor">
                <h2 class="display-section" id="studio-services-title" data-split>Services</h2>
                <?= render_deco('tag', 'What we put inside', 'deco--side', -4) ?>
            </div>
        </div>
        <?= render_services('aqua') ?>
    </div>
</section>

<!-- 3. Creative Process: the die-line folds into a box -->
<section class="section process" aria-labelledby="process-title" data-process>
    <div class="container process__grid">
        <div class="process__aside">
            <div class="deco-anchor">
                <h2 class="display-section" id="process-title" data-split>Creative process</h2>
                <?= render_deco('up', 'This side up', 'deco--above-r', 6) ?>
            </div>
            <div class="process__net">
                <!-- Box die-line: a flat cross-shaped net, one <path> per panel (folded in Stage 6) -->
                <svg class="dieline" viewBox="0 0 248 328" aria-hidden="true" focusable="false">
                    <g transform="translate(4 4)">
                        <path id="panel-1" class="dieline__panel" d="M80 0 H160 V80 H80 Z" data-fold="1"/>
                        <path id="panel-2" class="dieline__panel" d="M80 80 H160 V160 H80 Z" data-fold="2"/>
                        <path id="panel-3" class="dieline__panel" d="M0 80 H80 V160 H0 Z" data-fold="3"/>
                        <path id="panel-4" class="dieline__panel" d="M160 80 H240 V160 H160 Z" data-fold="4"/>
                        <path id="panel-5" class="dieline__panel" d="M80 160 H160 V240 H80 Z" data-fold="5"/>
                        <path id="panel-6" class="dieline__panel" d="M80 240 H160 V320 H80 Z" data-fold="6"/>
                    </g>
                </svg>
                <span class="stamp process__stamp" aria-hidden="true" data-sticker>Sealed</span>
            </div>
        </div>

        <ol class="steps" role="list">
            <?php foreach ($process as $i => $step): ?>
                <li class="step" data-step="<?= $i + 1 ?>" data-reveal="step">
                    <span class="step__index" aria-hidden="true"><?= sprintf('%02d', $i + 1) ?></span>
                    <h3 class="step__title"><span class="visually-hidden">Step <?= $i + 1 ?>: </span><?= e($step) ?></h3>
                </li>
            <?php endforeach; ?>
        </ol>
    </div>
</section>

<!-- 4. Pricing: "The price tag" -->
<section class="section section--orange pricing" aria-labelledby="pricing-title">
    <div class="container pricing__grid">
        <div class="deco-anchor">
            <h2 class="display-section" id="pricing-title" data-split>Pricing</h2>
            <?= render_deco('fragile', 'Fragile', 'deco--side', -7) ?>
            <?= render_deco('tape', 'Indicative', 'deco--above-l deco--extra', 3) ?>
        </div>
        <div class="price-tag" data-sticker>
            <span class="price-tag__hole" aria-hidden="true"></span>
            <p class="price-tag__label"><?= e($pricing['label']) ?></p>
            <p class="price-tag__range" data-count><?= e($pricing['range']) ?></p>
            <p class="price-tag__note"><?= e($pricing['note']) ?></p>
        </div>
    </div>
</section>

<!-- 5. Marquee -->
<?= render_marquee('studio-marquee') ?>

<!-- 6. Project inquiry: the shipping label -->
<section class="section section--violet inquiry" id="inquiry" aria-labelledby="inquiry-title" tabindex="-1">
    <div class="container inquiry__grid">
        <div class="inquiry__intro">
            <div class="deco-anchor">
                <h2 class="display-section" id="inquiry-title" data-split>Start a project</h2>
                <?= render_deco('stamp', 'Priority', 'deco--above-r', -8) ?>
            </div>
            <p class="lead">
                Fill in the label and tell us what you are packaging. Every field is required unless it says optional.
            </p>
        </div>

        <div class="ship-label<?= $result ? ' ship-label--done' : '' ?>" data-form-state="<?= $result ? 'success' : ($errors ? 'error' : 'idle') ?>">
            <div class="ship-label__top" aria-hidden="true">
                <span class="ship-label__mark">Priority &middot; Handle with care</span>
                <svg class="ship-label__barcode" viewBox="0 0 120 32" preserveAspectRatio="none" focusable="false">
                    <?php
                    // Decorative barcode bars (fixed pattern)
                    $x = 0;
                    foreach ([2, 1, 3, 1, 1, 2, 4, 1, 2, 1, 1, 3, 2, 1, 1, 2, 3, 1, 2, 2, 1, 1, 4, 1, 2, 1, 3, 1, 1, 2] as $k => $w) {
                        if ($k % 2 === 0) {
                            echo '<rect x="' . $x . '" y="0" width="' . $w . '" height="32"/>';
                        }
                        $x += $w + 1;
                    }
                    ?>
                </svg>
            </div>

            <div class="ship-label__to" aria-hidden="true">
                <span class="ship-label__micro">To</span>
                <span class="ship-label__address">Studio OBRAHON &middot; Kalibo, Aklan, Philippines</span>
            </div>

            <?php if ($result): ?>
                <div class="ship-label__result" role="status" tabindex="-1" id="inquiry-result">
                    <span class="stamp stamp--result" aria-hidden="true" data-sticker><?= $result['sent'] ? 'Received' : 'Demo: not sent' ?></span>
                    <?php if ($result['sent']): ?>
                        <p class="ship-label__message">Thanks, <?= e($result['name']) ?>. Your inquiry was sent to the studio.</p>
                    <?php elseif ($result['attempted']): ?>
                        <p class="ship-label__message">Thanks, <?= e($result['name']) ?>. Your details look good, but the email could not be sent, so the studio has not received it yet. Please try again later.</p>
                    <?php else: ?>
                        <p class="ship-label__message">Thanks, <?= e($result['name']) ?>. Your details look good. This is a demo form and has not been sent yet.</p>
                    <?php endif; ?>
                    <a class="btn btn--dark" href="<?= e(base_path('studio.php#inquiry')) ?>">Fill in another label</a>
                </div>
            <?php else: ?>
                <?php if ($errors): ?>
                    <div class="flash flash--error error-summary" role="alert" tabindex="-1" id="error-summary">
                        <span class="flash__label">Error:</span>
                        <div>
                            <p><strong>Please fix <?= count($errors) === 1 ? 'this problem' : 'these ' . count($errors) . ' problems' ?>. Nothing was sent.</strong></p>
                            <ul class="error-summary__list">
                                <?php foreach ($errors as $field => $message): ?>
                                    <li>
                                        <?php if ($field === 'form'): ?>
                                            <?= e($message) ?>
                                        <?php else: ?>
                                            <a href="#<?= e($field) ?>"><?= e($fieldLabels[$field]) ?>: <?= e($message) ?></a>
                                        <?php endif; ?>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                <?php endif; ?>

                <form class="form ship-label__form surface-light" method="post" action="<?= e(base_path('studio.php#inquiry')) ?>" novalidate>
                    <?= csrf_field() ?>

                    <fieldset class="ship-label__group">
                        <legend class="ship-label__micro">From</legend>

                        <div class="field">
                            <label class="field__label" for="full_name">Full Name</label>
                            <input class="field__input" type="text" id="full_name" name="full_name" value="<?= e($values['full_name']) ?>"
                                   autocomplete="name" maxlength="100" required<?= $aria('full_name') ?>>
                            <?= $fieldError('full_name') ?>
                        </div>

                        <div class="field">
                            <label class="field__label" for="email">Email Address</label>
                            <input class="field__input" type="email" id="email" name="email" value="<?= e($values['email']) ?>"
                                   autocomplete="email" maxlength="254" required<?= $aria('email') ?>>
                            <?= $fieldError('email') ?>
                        </div>

                        <div class="field">
                            <label class="field__label" for="business">Business or Brand Name <span class="field__optional">(optional)</span></label>
                            <input class="field__input" type="text" id="business" name="business" value="<?= e($values['business']) ?>"
                                   autocomplete="organization" maxlength="150"<?= $aria('business') ?>>
                            <?= $fieldError('business') ?>
                        </div>
                    </fieldset>

                    <fieldset class="ship-label__group">
                        <legend class="ship-label__micro">Contents</legend>

                        <div class="field">
                            <label class="field__label" for="requirement">Packaging Requirement</label>
                            <select class="field__input" id="requirement" name="requirement" required<?= $aria('requirement') ?>>
                                <option value=""<?= $values['requirement'] === '' ? ' selected' : '' ?>>Choose one</option>
                                <?php foreach ($requirementOptions as $value => $label): ?>
                                    <option value="<?= e($value) ?>"<?= $values['requirement'] === $value ? ' selected' : '' ?>><?= e($label) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <?= $fieldError('requirement') ?>
                        </div>

                        <div class="field">
                            <label class="field__label" for="description">Project Description</label>
                            <textarea class="field__input" id="description" name="description" rows="6" maxlength="2000" required<?= $aria('description', true) ?>><?= e($values['description']) ?></textarea>
                            <p class="field__hint" id="description-hint">20 to 2000 characters. What is the product, who is it for, and roughly how many pieces?</p>
                            <?= $fieldError('description') ?>
                        </div>
                    </fieldset>

                    <div class="ship-label__actions">
                        <button class="btn btn--primary" type="submit" data-press>Send inquiry</button>
                        <?php if (!$mailEnabled): ?>
                            <p class="ship-label__note">Demo form: your details are checked but not stored or sent.</p>
                        <?php endif; ?>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- 7. Closing CTA: the moving "Start a Project" wall -->
<?= render_cta_wall('studio-cta', 'orange') ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
