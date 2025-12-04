<div class="container mt-4 min-vh-60">

    <h3 class="mb-4">Список файлов</h3>

    <div class="modal fade" id="ajaxResultModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title" id="ajaxModalTitle">Результат</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body" id="ajaxModalMessage">
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Закрыть</button>
                </div>

            </div>
        </div>
    </div>

    <div class="modal fade" id="downloadModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Выгрузить файл</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body text-center">
                    <button class="btn btn-success m-2" onclick="downloadFile(currentFileId, 'Excel')">
                        Выгрузить в Excel
                    </button>

                    <button class="btn btn-danger m-2" onclick="downloadFile(currentFileId, 'PDF')">
                        Выгрузить в PDF
                    </button>
                </div>

            </div>
        </div>
    </div>


    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Имя</th>
                <th>Дата загрузки</th>
                <th>Дата изменения</th>
                <th>Кол-во строк</th>
                <th width="180">Действия</th>
            </tr>
        </thead>

        <tbody>
            <?php if (!empty($files)): ?>
                <?php foreach ($files as $f): ?>
                    <tr id='item-<?= $f['id'] ?>'>
                        <td><?= htmlspecialchars($f['filename']) ?></td>
                        <td><?= date('d.m.Y H:i', strtotime($f['createdAt'])) ?></td>
                        <td><?= date('d.m.Y H:i', strtotime($f['updatedAt'])) ?></td>
                        <td><?= (int)$f['rowCount'] ?></td>
                        <td>
                            <a class="btn btn-sm btn-outline-primary"
                                title="Просмотр"
                                href="<?= site_url('/files/view') . '/' . $f['id'] ?>">
                                <i class="bi bi-eye"></i>
                            </a>

                            <a class="btn btn-sm btn-outline-danger"
                                title="Удалить"
                                id="deleteButton"
                                onclick="deleteRow(<?= $f['id'] ?>)">
                                <i class=" bi bi-trash"></i>
                            </a>

                            <a class="btn btn-sm btn-outline-success"
                                title="Скачать"
                                onclick="openDownloadModal(<?= $f['id'] ?>)">>
                                <i class="bi bi-download"></i>
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" class="text-center">Нет данных</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="mt-3">
        <?= $pager->links() ?>
    </div>

</div>
<script>
    function deleteRow(id) {
        var isDelete = confirm("Вы уверены что хотите удалить этот файл?");
        if (isDelete) {
            $.post("<?php echo base_url("/files/delete"); ?>", {
                id: id
            }, function(result) {
                if (result.status) {
                    var itemId = '#item-' + id;
                    $(itemId).remove();
                    showAjaxResult('success', 'Файл успешно удалён!');
                } else {
                    showAjaxResult('error', 'Произошла ошибка при удалении файла.');
                }
            }, 'json');
        }
    }


    function showAjaxResult(status, message) {
        const modal = new bootstrap.Modal(document.getElementById('ajaxResultModal'));

        const title = document.getElementById('ajaxModalTitle');
        const body = document.getElementById('ajaxModalMessage');

        body.innerHTML = message;

        if (status === 'success') {
            title.innerHTML = '<span class="text-success"><i class="bi bi-check-circle"></i> Успех</span>';
        } else {
            title.innerHTML = '<span class="text-danger"><i class="bi bi-x-circle"></i> Ошибка</span>';
        }

        modal.show();
    }

    let currentFileId = null;

    function openDownloadModal(id) {
        currentFileId = id;
        let modal = new bootstrap.Modal(document.getElementById('downloadModal'));
        modal.show();
    }

    function downloadFile(id, type) {
        let form = document.createElement('form');
        form.method = 'POST';
        form.action = 'download';

        let inputId = document.createElement('input');
        inputId.type = 'hidden';
        inputId.name = 'id';
        inputId.value = id;

        let inputType = document.createElement('input');
        inputType.type = 'hidden';
        inputType.name = 'type';
        inputType.value = type;

        form.appendChild(inputId);
        form.appendChild(inputType);
        document.body.appendChild(form);

        form.submit();
    }
</script>