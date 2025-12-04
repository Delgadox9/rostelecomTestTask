<div class="container d-flex justify-content-center align-items-center min-vh-60 pb-5">
    <div class="row justify-content-center w-100">
        <div class="col-md-6">

            <div class="card shadow-sm">
                <div class="card-header">
                    <h4 class="mb-0">Загрузка Excel-файла</h4>
                </div>

                <div class="card-body">

                    <div class="alert alert-warning">
                        Можно загружать только Excel-файлы (.xls, .xlsx)
                    </div>

                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                <?php foreach ($errors as $error): ?>
                                    <li><?= esc($error) ?></li>
                                <?php endforeach ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($success)): ?>
                        <div class="alert alert-success">
                            <ul class="mb-0">
                                <li>Файл успешно загружен</li>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <?= form_open_multipart('files/upload/upload') ?>

                    <div class="mb-3">
                        <label for="userfile" class="form-label">Выберите файл</label>
                        <input class="form-control" type="file" id="userfile" name="userfile">
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="javascript:history.back()" class="btn btn-secondary">
                            Назад
                        </a>

                        <button type="submit" class="btn btn-primary">
                            Загрузить
                        </button>
                    </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>