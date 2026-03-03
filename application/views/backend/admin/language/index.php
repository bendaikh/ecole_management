<!-- start page title -->
<div class="row ">
  <div class="col-xl-12">
    <div class="card">
      <div class="card-body py-2">
        <h4 class="page-title d-inline-block">
          <i class="mdi mdi-database title_icon"></i> <?php echo get_phrase('languages'); ?>
        </h4>
        <button type="button" class="btn btn-outline-primary btn-rounded alignToTitle float-end mt-1" onclick="rightModal('<?php echo site_url('modal/popup/language/create'); ?>', '<?php echo get_phrase('add_language'); ?>')"> <i class="mdi mdi-plus"></i> <?php echo get_phrase('add_language'); ?></button>
      </div> <!-- end card body-->
    </div> <!-- end card -->
  </div><!-- end col-->
</div>
<!-- end page title -->

<div class="row justify-content-center">
    <div class="col-xl-8">
        <div class="card">
            <div class="card-body">
                <div class = "language_content">
                    <?php include 'list.php'; ?>
                </div> <!-- end table-responsive-->
            </div> <!-- end card body-->
        </div> <!-- end card -->
    </div><!-- end col-->
</div>


<script>
var showAllLanguages = function () {
    var url = '<?php echo route('language/list'); ?>';

    $.ajax({
        type : 'GET',
        url: url,
        success : function(response) {
            $('.language_content').html(response);
            initDataTable('basic-datatable');
        }
    });
}

// Show import modal
function showImportModal(language) {
    var modalContent = `
        <div class="modal fade" id="importModal" tabindex="-1" role="dialog">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Import Phrases for ${language.charAt(0).toUpperCase() + language.slice(1)}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form id="importPhraseForm" enctype="multipart/form-data">
                            <input type="hidden" name="language_code" value="${language}">
                            <div class="mb-3">
                                <label class="form-label">Select CSV or Excel File</label>
                                <input type="file" class="form-control" name="phrase_file" id="phrase_file" accept=".csv,.xlsx,.xls" required>
                                <small class="form-text text-muted">
                                    Supported formats: .csv (recommended), .xlsx, .xls<br>
                                    File should have 2 columns: "Phrase Key" and "Translated Value"
                                </small>
                            </div>
                            <div class="alert alert-info">
                                <strong>Tip:</strong> Export the current phrases first to get the correct format, then edit and import back.
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-primary" onclick="importPhrases('${language}')">Import</button>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    $('body').append(modalContent);
    $('#importModal').modal('show');
    
    $('#importModal').on('hidden.bs.modal', function () {
        $(this).remove();
    });
}

// Import phrases function
function importPhrases(language) {
    var formData = new FormData($('#importPhraseForm')[0]);
    
    if ($('#phrase_file')[0].files.length === 0) {
        error_notify('Please select a file to import');
        return;
    }
    
    $.ajax({
        type: 'POST',
        url: '<?php echo route('language/import_phrases'); ?>',
        data: formData,
        processData: false,
        contentType: false,
        beforeSend: function() {
            $('.btn-primary').prop('disabled', true).html('<i class="mdi mdi-loading mdi-spin"></i> Importing...');
        },
        success: function(response) {
            var result = JSON.parse(response);
            if (result.status === 'success') {
                success_notify(result.message);
                $('#importModal').modal('hide');
                showAllLanguages();
            } else {
                error_notify(result.message);
            }
        },
        error: function() {
            error_notify('An error occurred during import');
        },
        complete: function() {
            $('.btn-primary').prop('disabled', false).html('Import');
        }
    });
}
</script>
