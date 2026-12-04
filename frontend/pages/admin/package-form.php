<?php

declare(strict_types=1);

require_once __DIR__ . '/../../../backend/bootstrap.php';
require_once __DIR__ . '/../../../backend/controllers/PackageController.php';

$packageController = new PackageController($packageService, $csrfService, $authService);
$packageController->requireAdmin();

$packageId = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1],
]);
$isEdit = $packageId !== false && $packageId !== null;
$editLookupFailed = false;
$fieldErrors = [];
$formErrors = [];
$destinations = $destinationModel->listActive();

$values = [
    'destination_name' => '',
    'title' => '',
    'summary' => '',
    'description' => '',
    'duration_days' => '',
    'price' => '',
    'is_active' => '1',
    'is_featured' => '0',
];

if ($isEdit) {
    try {
        $existing = $packageService->findById((int) $packageId);
        $values = [
            'destination_name' => (string) ($existing['destination_name'] ?? ''),
            'title' => (string) $existing['title'],
            'summary' => (string) $existing['summary'],
            'description' => (string) $existing['description'],
            'duration_days' => (string) $existing['duration_days'],
            'price' => (string) $existing['price'],
            'is_active' => ((int) $existing['is_active'] === 1) ? '1' : '0',
            'is_featured' => ((int) ($existing['is_featured'] ?? 0) === 1) ? '1' : '0',
        ];
    } catch (RuntimeException $exception) {
        http_response_code(404);
        $formErrors[] = $exception->getMessage();
        $editLookupFailed = true;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$editLookupFailed) {
    $values = [
        'destination_name' => trim((string) ($_POST['destination_name'] ?? '')),
        'title' => trim((string) ($_POST['title'] ?? '')),
        'summary' => trim((string) ($_POST['summary'] ?? '')),
        'description' => trim((string) ($_POST['description'] ?? '')),
        'duration_days' => (string) ($_POST['duration_days'] ?? ''),
        'price' => (string) ($_POST['price'] ?? ''),
        'is_active' => isset($_POST['is_active']) ? '1' : '0',
        'is_featured' => isset($_POST['is_featured']) ? '1' : '0',
    ];

    $result = $packageController->save($isEdit ? (int) $packageId : null, array_merge($_POST, [
        'destination_name' => $values['destination_name'],
        'is_active' => $values['is_active'],
        'is_featured' => $values['is_featured'],
    ]));

    if ($result['ok']) {
        flash_set('success', $isEdit ? __('admin.flash_updated') : __('admin.flash_created'));
        redirect(app_url('/frontend/pages/admin/packages.php'));
    }

    if (isset($result['errors'])) {
        $fieldErrors = $result['errors'];
    }
    if (isset($result['message'])) {
        $formErrors[] = $result['message'];
    }
}

$activeNav = 'admin';
$pageTitle = ($isEdit ? __('admin.form_edit') : __('admin.form_new')) . ' | Admin';
require __DIR__ . '/../../components/head.php';
require __DIR__ . '/../../components/header.php';
?>
<main id="conteudo" class="mx-auto max-w-3xl px-4 py-10">
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-dt-ink"><?= e($isEdit ? __('admin.form_edit') : __('admin.form_new')) ?></h1>
            <p class="mt-2 text-sm text-dt-muted">
                <a class="font-semibold text-dt-orange hover:underline" href="<?= e(app_url('/frontend/pages/admin/packages.php')) ?>"><?= e(__('admin.form_back')) ?></a>
            </p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a class="inline-flex h-9 items-center rounded-full bg-dt-orange px-4 text-sm font-semibold text-white hover:brightness-95" href="<?= e(app_url('/frontend/pages/admin/packages.php')) ?>"><?= e(__('admin.packages')) ?></a>
            <a class="inline-flex h-9 items-center rounded-full border border-dt-orange px-4 text-sm font-semibold text-dt-orange hover:bg-[#fff8ee]" href="<?= e(app_url('/frontend/pages/admin/users.php')) ?>"><?= e(__('admin.customers')) ?></a>
            <a class="inline-flex h-9 items-center rounded-full border border-dt-orange px-4 text-sm font-semibold text-dt-orange hover:bg-[#fff8ee]" href="<?= e(app_url('/frontend/pages/admin/reservations.php')) ?>"><?= e(__('admin.reservations')) ?></a>
        </div>
    </div>

    <?php require __DIR__ . '/../../components/messages.php'; ?>

    <?php if ($formErrors !== []): ?>
        <div class="mb-4 rounded-xl border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-900" role="alert">
            <?php foreach ($formErrors as $error): ?>
                <p><?= e((string) $error) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if (!$editLookupFailed): ?>
    <form method="post" class="mt-2 space-y-4 rounded-xl border border-[#eee] bg-white p-6 shadow-sm" novalidate>
        <input type="hidden" name="csrf_token" value="<?= e($csrfService->token()) ?>">

        <div>
            <label class="mb-1 block text-sm font-semibold" for="destination_name"><?= e(__('admin.form_destination')) ?></label>
            <input
                class="w-full rounded-lg border border-[#f3d7a8] px-3 py-2 outline-none focus:border-dt-orange"
                id="destination_name"
                name="destination_name"
                list="destination-suggestions"
                required
                maxlength="120"
                autocomplete="off"
                placeholder="<?= e(__('admin.form_destination_placeholder')) ?>"
                value="<?= e($values['destination_name']) ?>"
            >
            <datalist id="destination-suggestions">
                <?php foreach ($destinations as $destination): ?>
                    <option value="<?= e((string) $destination['name']) ?>"></option>
                <?php endforeach; ?>
            </datalist>
            <p class="mt-1 text-xs text-dt-muted"><?= e(__('admin.form_destination_hint')) ?></p>
            <?php if (isset($fieldErrors['destination_name'])): ?>
                <p class="mt-1 text-sm text-red-700"><?= e($fieldErrors['destination_name']) ?></p>
            <?php endif; ?>
        </div>

        <div>
            <label class="mb-1 block text-sm font-semibold" for="title"><?= e(__('admin.form_title')) ?></label>
            <input class="w-full rounded-lg border border-[#f3d7a8] px-3 py-2 outline-none focus:border-dt-orange" id="title" name="title" required maxlength="160" value="<?= e($values['title']) ?>">
            <?php if (isset($fieldErrors['title'])): ?>
                <p class="mt-1 text-sm text-red-700"><?= e($fieldErrors['title']) ?></p>
            <?php endif; ?>
        </div>

        <div>
            <label class="mb-1 block text-sm font-semibold" for="summary"><?= e(__('admin.form_summary')) ?></label>
            <input class="w-full rounded-lg border border-[#f3d7a8] px-3 py-2 outline-none focus:border-dt-orange" id="summary" name="summary" required maxlength="255" value="<?= e($values['summary']) ?>">
            <?php if (isset($fieldErrors['summary'])): ?>
                <p class="mt-1 text-sm text-red-700"><?= e($fieldErrors['summary']) ?></p>
            <?php endif; ?>
        </div>

        <div>
            <label class="mb-1 block text-sm font-semibold" for="description"><?= e(__('admin.form_description')) ?></label>
            <textarea class="w-full rounded-lg border border-[#f3d7a8] px-3 py-2 outline-none focus:border-dt-orange" id="description" name="description" rows="5" required><?= e($values['description']) ?></textarea>
            <?php if (isset($fieldErrors['description'])): ?>
                <p class="mt-1 text-sm text-red-700"><?= e($fieldErrors['description']) ?></p>
            <?php endif; ?>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="mb-1 block text-sm font-semibold" for="duration_days"><?= e(__('admin.form_duration')) ?></label>
                <input class="w-full rounded-lg border border-[#f3d7a8] px-3 py-2 outline-none focus:border-dt-orange" id="duration_days" name="duration_days" type="number" min="1" max="365" required value="<?= e($values['duration_days']) ?>">
                <?php if (isset($fieldErrors['duration_days'])): ?>
                    <p class="mt-1 text-sm text-red-700"><?= e($fieldErrors['duration_days']) ?></p>
                <?php endif; ?>
            </div>
            <div>
                <label class="mb-1 block text-sm font-semibold" for="price"><?= e(__('admin.form_price')) ?></label>
                <input class="w-full rounded-lg border border-[#f3d7a8] px-3 py-2 outline-none focus:border-dt-orange" id="price" name="price" type="number" min="0" step="0.01" required value="<?= e($values['price']) ?>">
                <?php if (isset($fieldErrors['price'])): ?>
                    <p class="mt-1 text-sm text-red-700"><?= e($fieldErrors['price']) ?></p>
                <?php endif; ?>
            </div>
        </div>

        <div class="flex flex-col gap-3">
            <div class="flex items-center gap-2">
                <input id="is_active" name="is_active" type="checkbox" value="1" <?= $values['is_active'] === '1' ? 'checked' : '' ?>>
                <label class="text-sm font-semibold" for="is_active"><?= e(__('admin.form_active')) ?></label>
            </div>
            <div class="flex items-center gap-2">
                <input id="is_featured" name="is_featured" type="checkbox" value="1" <?= $values['is_featured'] === '1' ? 'checked' : '' ?>>
                <label class="text-sm font-semibold" for="is_featured"><?= e(__('admin.form_featured')) ?></label>
            </div>
        </div>

        <button class="inline-flex h-10 items-center rounded-full bg-dt-orange px-5 text-sm font-semibold text-white hover:brightness-95" type="submit">
            <?= e($isEdit ? __('admin.form_save') : __('admin.form_create')) ?>
        </button>
    </form>
    <?php endif; ?>
<?php require __DIR__ . '/../../components/footer.php'; ?>
