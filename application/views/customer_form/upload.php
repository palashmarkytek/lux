<!DOCTYPE html>
<html lang="en">

<head>
    <title><?= $settings['application_name'] ?></title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="<?= base_url($settings['favicon']) ?>" sizes="20x20" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Use a different Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/js/bootstrap.min.js"></script>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f9f9f9;
            margin: 0;
            padding: 0;
            color: #333;
        }

        .container {
            width: 100%;
            max-width: 700px;
            margin: 0 auto;
            background-color: #ffffff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
        }

        .header img {
            max-width: 150px;
        }

        .content {
            margin: 20px 0;
            line-height: 1.6;
            text-align: left;
        }

        .footer {
            text-align: center;
            font-size: 14px;
            color: #777;
            margin-top: 20px;
        }

        .file-info {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 5px 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            margin-bottom: 10px;
            background-color: #f9f9f9;
        }

        .delete-icon {
            cursor: pointer;
            color: #dc3545;
        }

        .upload-icon {
            margin-left: 10px;
        }

        textarea {
            resize: none;
        }

        .btn-link {
            padding: 0;
            font-size: 14px;
            color: #007bff;
        }

        .btn-link:hover {
            text-decoration: underline;
            color: #0056b3;
        }

        label {
            font-weight: bold;
        }

        .head {
            margin: 20px 0;
            line-height: 1.6;
        }
    </style>
</head>

<body>
    <div class="container mt-5">
        <div class="header text-center">
            <img src="<?= base_url('assets/img/logo.png'); ?>" alt="Logo" class="mb-4">
        </div>
        <div class="content">
            <div class="head">
                <h3 class="text-center">
                    Document Uploads for <strong><?= html_escape($project['project_title']) ?></strong>
                    <small class="text-muted">(Project ID: <?= html_escape($project['display_id']) ?>)</small>
                </h3>

                <p class="mt-3">
                    Dear <strong><?= html_escape($project['client_name']) ?></strong>,
                </p>

                <p>
                    Please upload the required documents below. If you need any assistance, feel free to contact our
                    support team at:
                    <strong><?= html_escape($settings['contact_number']) ?></strong>
                </p>

                <p class="text-muted">
                    <i class="fa fa-info-circle"></i>
                    Allowed file types: <code>jpg</code>, <code>jpeg</code>, <code>png</code>, <code>pdf</code>,
                    <code>doc</code>, <code>docx</code>, <code>zip</code>, <code>xlsx</code>, <code>csv</code> and
                    <strong>Maximum file size:</strong> 500KB per file
                </p>
            </div>


            <div class="card-body">
                <?php $this->load->view('includes/_messages.php') ?>
                <?= form_open_multipart(base_url('bsr/upload/' . $token), ['class' => 'form-horizontal']) ?>

                <div class="row">
                    <?php foreach ($categories as $cat): ?>
                        <div class="col-md-12">
                            <h5 class="mt-4 text-center text-primary">
                                :: <?= html_escape($cat['category_name']) ?> ::
                            </h5>

                            <?php if (!empty($cat['items_list'])): ?>
                                <?php foreach ($cat['items_list'] as $item): ?>
                                    <?php $uploadedCount = count($item['uploads']); ?>
                                    <div class="mb-4">
                                        <label class="form-label fw-semibold d-flex justify-content-between">
                                            <?= html_escape($item['name']) ?>
                                            <span class="text-muted small">Uploaded (<?= $uploadedCount ?>/5)</span>
                                        </label>

                                        <?php if (!empty($item['uploads'])): ?>
                                            <ul class="list-unstyled mb-2">
                                                <?php foreach ($item['uploads'] as $doc): ?>
                                                    <li class="d-flex align-items-center justify-content-between">
                                                        <a href="<?= base_url($doc['path']) ?>" target="_blank"
                                                            class="text-decoration-none">
                                                            <i class="fa fa-paperclip me-1 text-secondary"></i>
                                                            <?= html_escape(basename($doc['name'])) ?>
                                                        </a>
                                                        <a href="javascript:void(0);" class="text-danger small ms-2"
                                                            data-doc-id="<?= $doc['id'] ?>"
                                                            data-file-name="<?= html_escape(basename($doc['name'])) ?>"
                                                            onclick="confirmDeleteFile(this)">
                                                            <i class="fa fa-trash"></i>
                                                        </a>
                                                    </li>
                                                <?php endforeach; ?>
                                            </ul>
                                        <?php endif; ?>

                                        <input type="file" name="upload_files[<?= $item['process_data_id'] ?>][]"
                                            class="form-control file-upload-input"
                                            accept=".jpg,.jpeg,.png,.pdf,.doc,.docx,.zip,.xlsx,.csv" multiple
                                            data-item-name="<?= html_escape($item['name']) ?>"
                                            data-existing-count="<?= $uploadedCount ?>">

                                        <div class="file-error text-danger mt-1 small"></div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <p class="text-muted text-center">No items available in this category.</p>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="d-grid mt-4">
                    <input type="submit" name="submit" value="Submit" class="btn btn-primary btn-block">
                </div>

                <?= form_close() ?>
            </div>

        </div>
        <div class="footer">
            <p>&copy; <?= date('Y') . ' ' . $settings['application_name']; ?>. All rights reserved.</p>
        </div>
    </div>
    <!-- ✅ Modal HTML (place it at the bottom of the page) -->
    <div class="modal fade" id="deleteFileModal" tabindex="-1" role="dialog" aria-labelledby="deleteFileLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <?= form_open('bsr/delete_uploaded_file/' . $token, ['id' => 'deleteFileForm']) ?>
            <input type="hidden" name="doc_id" id="modal_doc_id">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Confirm Deletion</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Are you sure you want to delete <strong id="modal_file_name">this file</strong>?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Yes, Delete</button>
                </div>
            </div>
            <?= form_close() ?>
        </div>
    </div>

    <!-- Bootstrap JS, Popper.js, and FontAwesome -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/js/bootstrap.min.js"></script>

    <!-- ✅ JS: Handle Modal and File Validations -->
    <script>
        function confirmDeleteFile(element) {
            const docId = element.getAttribute('data-doc-id');
            const fileName = element.getAttribute('data-file-name');

            document.getElementById('modal_doc_id').value = docId;
            document.getElementById('modal_file_name').innerText = fileName;
            new bootstrap.Modal(document.getElementById('deleteFileModal')).show();
        }

        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.file-upload-input').forEach(input => {
                input.addEventListener('change', function () {
                    const allowedTypes = ['jpg', 'jpeg', 'png', 'pdf', 'doc', 'docx', 'zip', 'xlsx', 'csv'];
                    const maxFileSizeKB = 500;
                    const errorContainer = this.nextElementSibling;
                    errorContainer.textContent = '';
                    const existing = parseInt(this.dataset.existingCount || 0);
                    const selected = this.files.length;

                    if (existing + selected > 5) {
                        errorContainer.textContent = `You can only upload ${5 - existing} more file(s) for this item.`;
                        this.value = '';
                        return;
                    }

                    for (let file of this.files) {
                        const ext = file.name.split('.').pop().toLowerCase();
                        const sizeKB = file.size / 1024;

                        if (!allowedTypes.includes(ext)) {
                            errorContainer.textContent = `"${file.name}" is not an allowed file type.`;
                            this.value = '';
                            return;
                        }

                        if (sizeKB > maxFileSizeKB) {
                            errorContainer.textContent = `"${file.name}" exceeds 500KB limit.`;
                            this.value = '';
                            return;
                        }
                    }
                });
            });
        });
    </script>
</body>

</html>