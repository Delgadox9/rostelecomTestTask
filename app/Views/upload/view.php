<div class="container mt-4 min-vh-60">
    <h4>Просмотр и редактирование Excel</h4>

    <?php
    $rows = [];
    foreach ($sheet->toArray() as $row) {
        $rows[] = $row;
    }
    ?>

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

    <div class="mb-3">
        <button class="btn btn-success" id="addRowBtn">Добавить строку</button>
    </div>

    <table class="table table-bordered" id="excelTable">
        <thead>
            <tr>
                <?php foreach ($rows[0] as $k => $v): ?>
                    <th>Колонка <?= $k + 1 ?></th>
                <?php endforeach; ?>
                <th width="80">Действия</th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>

    <div class="d-flex justify-content-between align-items-center mt-3">
        <button class="btn btn-secondary" id="prevPageBtn">Назад</button>

        <div>
            <span id="pageNumber"></span>
        </div>

        <button class="btn btn-secondary" id="nextPageBtn">Вперёд</button>
    </div>
    <hr>
    <div class="d-flex justify-content-between align-items-center mt-3">
        <a href="javascript:history.back()" class="btn btn-secondary">Вернуться</a>
        <button class="btn btn-primary" id="saveBtn">Сохранить</button>
    </div>
    <script>
        let allRows = <?= json_encode($rows) ?>;
        let rowsPerPage = 5;
        let currentPage = 1;

        function renderTable() {
            let tbody = $("#excelTable tbody");
            tbody.empty();

            let totalPages = Math.ceil(allRows.length / rowsPerPage);

            let start = (currentPage - 1) * rowsPerPage;
            let end = start + rowsPerPage;

            let pageRows = allRows.slice(start, end);

            pageRows.forEach((row, i) => {
                let tr = $("<tr>");

                row.forEach((cell, colIndex) => {
                    tr.append(`
                <td>
                    <input type="text"
                           value="${cell}"
                           data-index="${start + i}"
                           data-col="${colIndex}"
                           class="cellInput">
                </td>
            `);
                });

                tr.append(`
            <td>
                <button class="btn btn-danger btn-sm deleteRow"
                        data-index="${start + i}">
                    X
                </button>
            </td>
        `);

                tbody.append(tr);
            });

            $("#pageNumber").text(`Страница ${currentPage} из ${totalPages}`);

            $("#prevPageBtn").prop("disabled", currentPage === 1);
            $("#nextPageBtn").prop("disabled", currentPage === totalPages);
        }

        $(document).on("input", ".cellInput", function() {
            let row = $(this).data("index");
            let col = $(this).data("col");
            let value = $(this).val();

            allRows[row][col] = value;
        });

        $(document).on("click", ".deleteRow", function() {
            let index = $(this).data("index");

            allRows.splice(index, 1);
            renderTable();
        });

        $("#addRowBtn").click(function() {
            let cols = allRows[0].length;
            let newRow = new Array(cols).fill("");

            allRows.push(newRow);
            renderTable();
        });

        $("#prevPageBtn").click(function() {
            if (currentPage > 1) {
                currentPage--;
                renderTable();
            }
        });

        $("#nextPageBtn").click(function() {
            let totalPages = Math.ceil(allRows.length / rowsPerPage);
            if (currentPage < totalPages) {
                currentPage++;
                renderTable();
            }
        });

        $("#saveBtn").click(function() {
            $.ajax({
                url: "<?= site_url('files/save') ?>",
                method: "POST",
                contentType: "application/json",
                data: JSON.stringify({
                    id: "<?= $id ?>",
                    rows: allRows
                }),
                success: function(resultJson) {
                    var result = JSON.parse(resultJson);
                    if (result.status) {
                        showAjaxResult('success', result.message);
                    } else {
                        showAjaxResult('error', result.message);
                    }
                }
            });
        });

        $(document).ready(function() {
            renderTable();
        });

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
    </script>
</div>