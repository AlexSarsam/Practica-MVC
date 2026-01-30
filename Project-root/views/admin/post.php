<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="max-w-6xl mx-auto mt-10 p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">Gestionar Noticias</h1>
        <a href="index.php?action=admin_create_post" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            + Nueva Noticia
        </a>
    </div>

    <?php if (isset($_SESSION['success'])): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            <?= htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?>
        </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <?= htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?>
        </div>
    <?php endif; ?>

    <div class="bg-white shadow-md rounded my-6 overflow-x-auto">
        <table class="min-w-full w-full table-auto">
            <thead>
                <tr class="bg-gray-200 text-gray-600 uppercase text-sm leading-normal">
                    <th class="py-3 px-6 text-left">ID</th>
                    <th class="py-3 px-6 text-left">Título</th>
                    <th class="py-3 px-6 text-left">Estado</th>
                    <th class="py-3 px-6 text-center">Acciones</th>
                </tr>
            </thead>
            <tbody class="text-gray-600 text-sm font-light">
                <?php foreach ($posts as $post): ?>
                <tr class="border-b border-gray-200 hover:bg-gray-100">
                    <td class="py-3 px-6 text-left font-bold"><?= $post['id'] ?></td>
                    <td class="py-3 px-6 text-left"><?= htmlspecialchars($post['title']) ?></td>
                    <td class="py-3 px-6 text-left">
                        <?php if (($post['status'] ?? 'published') === 'published'): ?>
                            <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs">Publicado</span>
                        <?php else: ?>
                            <span class="bg-yellow-100 text-yellow-700 px-2 py-1 rounded text-xs">Borrador</span>
                        <?php endif; ?>
                    </td>
                    <td class="py-3 px-6 text-center">
                        <a href="index.php?action=admin_edit_post&id=<?= $post['id'] ?>" class="text-blue-500 hover:text-blue-700 mr-4">Editar</a>
                        <?php if (($post['status'] ?? 'published') === 'published'): ?>
                            <a href="index.php?action=admin_toggle_post_status&id=<?= $post['id'] ?>&status=draft" class="text-yellow-600 hover:text-yellow-800 mr-4">Despublicar</a>
                        <?php else: ?>
                            <a href="index.php?action=admin_toggle_post_status&id=<?= $post['id'] ?>&status=published" class="text-green-600 hover:text-green-800 mr-4">Publicar</a>
                        <?php endif; ?>
                        <a href="index.php?action=admin_delete_post&id=<?= $post['id'] ?>" class="text-red-500 hover:text-red-700" onclick="return confirm('¿Borrar?');">Borrar</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        <a href="index.php?action=admin_dashboard" class="text-gray-500 underline">← Volver al Panel</a>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>