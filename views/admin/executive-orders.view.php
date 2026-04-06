<?php require base_path('views/partials/head.php') ?>
<?php require base_path('views/partials/nav.php') ?>

<div class="sl-mainpanel" style="padding: 5px;">
  <!-- <div class="sl-pagebody"> -->
  <div class="card pd-20 pd-sm-40" style="border-radius: 20px; width: 100%;">
    <div class="table-responsive">
      <table id="dtbExecutiveOrder" class="table display dt-responsive nowrap">
        <thead>
          <tr>
            <th class="wd-5p" style="cursor: default;">ORDER NO.</th>
            <th class="wd-5p" style="cursor: default;">PARTICULAR(S)</th>
            <th class="wd-5p">DATE SIGNED</th>
            <th class="wd-5p">FILE</th>
            <th class="wd-5p"></th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($executiveOrders as $item):
            $editFields = [
              'id' => $item['id'],
              'date_signed' => $item['date_signed'],
              'order_number' => $item['order_number'],
              'particular' => $item['particular'],
              'document_file' => $item['document_file']
            ];

            $jsonEditFields = json_encode($editFields, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE)
          ?>
            <tr style="<?= $item['is_deleted'] ? 'background-color: #ffd4d8' : '' ?>">
              <td style="<?= $item['is_deleted'] ? 'background-color: #ffd4d8' : '' ?>"><?= $item['order_number'] ?></td>
              <td><?= $item['particular'] ?></td>
              <td><?= substr($item['date_signed'], 0, 10) ?></td>
              <td>
                <a href="/uploads/executive_orders/<?= $item['document_file'] ?>" target="_blank">
                  <?= $item['document_file'] ?>
                </a>
              </td>
              <td class="btn-column">
                <?php if ($item['is_deleted']) : ?>
                  <i title="You cannot edit this deleted item" class="icon ion-edit mr-3" style="pointer-events: auto; color: #B0A6AD; font-size: x-large;"></i>
                  <!-- <i title="Delete" class="icon ion-trash-a openCommModalDelete" data-toggle="modal" data-target="#modalDelete" data-id="<?= $item['id']; ?>" style="cursor: pointer; color: red; font-size: x-large;"></i> -->
                  <i title="Restore" class="icon ion-refresh openCommModalRestore" data-toggle="modal" data-target="#modalRestore" data-id="<?= $item['id']; ?>" style="cursor: pointer; font-size: x-large"></i>
                <?php else : ?>
                  <i title="Edit" class="icon ion-edit mr-3 executiveOrderModalEdit" data-toggle="modal" data-target="#modalEdit" data-item='<?= $jsonEditFields ?>' style="cursor:pointer; font-size: x-large;"></i>
                  <i title="Delete" class="icon ion-trash-a openCommModalDelete" data-toggle="modal" data-target="#modalDelete" data-id="<?= $item['id']; ?>" style="cursor: pointer; color: red; font-size: x-large;"></i>
                <?php endif ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div><!-- table-wrapper -->
  </div><!-- card -->
  <!-- </div> -->
</div>
<!-- ########## END: MAIN PANEL ########## -->

<div id="modalCommCreate" data-backdrop="static" class="modal fade">
  <form action="/executive-order/create" method="POST" id="formCommCreate" class="modal-dialog modal-lg" role="document" data-parsley-validate enctype="multipart/form-data">
    <div class="modal-content tx-size-sm">
      <div class="card pd-20 pd-sm-40">
        <h6 class="card-body-title mg-b-20 mg-sm-b-30">Create new item</h6>
        <div class="form-layout">
          <div class="row mg-b-25">
            <div class="col-lg-4">
              <div class="form-group mg-b-10-force parsley-select">
                <label class="form-control-label">Executive Order No.:</label>
                <input class="form-control" id="orderNumber" type="text" name="orderNumber" placeholder="Enter order number">
              </div>
            </div>
            <div class="col-lg-4">
              <div class="form-group mg-b-10-force">
                <label class="form-control-label">Date Signed: <span class="tx-danger">*</span></label>
                <div class="input-group">
                  <span class="input-group-addon"><i class="icon ion-calendar tx-16 lh-0 op-6"></i></span>
                  <input type="text" class="form-control fc-datepicker" id="dateSigned" name="dateSigned" placeholder="YYYY-MM-DD"
                    data-parsley-pattern="^(19|20)\d\d-(0[1-9]|1[0-2])-(0[1-9]|[12]\d|3[01])$" data-parsley-pattern-message="Invalid Date">
                </div>
              </div>
            </div>
            <div class="col-lg-12">
              <div class="form-group mg-b-10-force parsley-select">
                <label class="form-control-label">Document File:</label>
                <div class="input-group" id="docFileBox" style="cursor:pointer; position:relative;">
                  <span class="input-group-addon">
                    <i class="icon fa fa-upload tx-16 lh-0 op-6"></i>
                  </span>
                  <input type="text" id="docFileTextCreate" class="form-control" placeholder="Choose file...">
                  <input type="file" id="docFileCreate" name="docFileCreate" required
                    style="position:absolute; top:0; left:0; width:100%; height:100%; opacity:0; cursor:pointer; z-index:10;">
                </div>
              </div>
            </div>
            <div class="col-lg-12">
              <div class="form-group">
                <label class="form-control-label">Particular(s):</label>
                <input class="form-control" id="particular" type="text" name="particular" placeholder="Enter particular(s)">
              </div>
            </div>
          </div><!-- row -->
        </div><!-- form-layout -->
      </div><!-- card -->
      <div class="modal-footer">
        <button class="btn btn-info mg-r-5">Submit</button>
        <button class="btn btn-danger" data-dismiss="modal">Cancel</button>
      </div>
    </div>
  </form>
</div><!-- modal -->

<!-- delete modal -->
<div id="modalDelete" data-backdrop="static" class="modal fade">
  <div class="modal-dialog modal-sm" role="document">
    <div class="modal-content bd-0 tx-14">
      <form action="/executive-order/delete" method="POST">
        <div class="modal-header pd-x-20">
          <h6 class="tx-14 mg-b-0 tx-uppercase tx-inverse tx-bold">Confirmation</h6>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body pd-20">
          <p class="mg-b-5">Are you sure you want to delete this item?</p>
        </div>
        <div class="modal-footer justify-content-center">
          <input type="hidden" name="_method" value="PATCH">
          <input type="hidden" name="item_id" id="itemIdDelete">
          <button type="submit" class="btn btn-info pd-x-20">Yes</button>
          <button type="button" class="btn btn-danger pd-x-20" data-dismiss="modal">No</button>
        </div>
      </form>
    </div>
  </div><!-- modal-dialog -->
</div><!-- modal -->

<!-- restore modal -->
<div id="modalRestore" data-backdrop="static" class="modal fade">
  <div class="modal-dialog modal-sm" role="document">
    <div class="modal-content bd-0 tx-14">
      <form action="/executive-order/restore" method="POST">
        <div class="modal-header pd-x-20">
          <h6 class="tx-14 mg-b-0 tx-uppercase tx-inverse tx-bold">Confirmation</h6>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body pd-20">
          <p class="mg-b-5">Are you sure you want to restore this item?</p>
        </div>
        <div class="modal-footer justify-content-center">
          <input type="hidden" name="_method" value="PATCH">
          <input type="hidden" name="item_id" id="itemIdRestore">
          <button type="submit" class="btn btn-info pd-x-20">Yes</button>
          <button type="button" class="btn btn-danger pd-x-20" data-dismiss="modal">No</button>
        </div>
      </form>
    </div>
  </div><!-- modal-dialog -->
</div><!-- modal -->

<!-- edit modal (DISABLED FOR NOW) -->
<div id="modalEdit" data-backdrop="static" class="modal fade">
  <form action="/executive-order/edit" id="commEditForm" method="POST" class="modal-dialog modal-lg" role="document" data-parsley-validate enctype="multipart/form-data">
    <input type="hidden" name="_method" value="PATCH">
    <input type="hidden" name="id" id="itemId">
    <input type="hidden" name="userEditor" value="<?= $_SESSION['user']['user_id'] ?>">
    <div class="modal-content tx-size-sm">
      <div class="card pd-20 pd-sm-40">
        <h6 class="card-body-title mg-b-20 mg-sm-b-30">Edit item</h6>
        <div class="form-layout">
          <div class="row mg-b-25">
            <div class="col-lg-4">
              <div class="form-group mg-b-10-force parsley-select">
                <label class="form-control-label">Executive Order No.:</label>
                <input class="form-control" id="itemOrderNumber" type="text" name="orderNumber" placeholder="Enter order number">
              </div>
            </div>
            <div class="col-lg-4">
              <div class="form-group mg-b-10-force">
                <label class="form-control-label">Date Signed: <span class="tx-danger">*</span></label>
                <div class="input-group">
                  <span class="input-group-addon"><i class="icon ion-calendar tx-16 lh-0 op-6"></i></span>
                  <input type="text" class="form-control fc-datepicker-edit" id="itemDateSigned" name="dateSigned" placeholder="YYYY-MM-DD"
                    data-parsley-pattern="^(19|20)\d\d-(0[1-9]|1[0-2])-(0[1-9]|[12]\d|3[01])$" data-parsley-pattern-message="Invalid Date">
                  <!-- <input type="text" class="form-control fc-datepicker" id="date" name="date" required placeholder="YYYY-MM-DD"
                    data-parsley-pattern="^\\d{4}-\\d{2}-\\d{2}$" data-parsley-pattern-message="Use format YYYY-MM-DD"> -->
                </div>
              </div>
            </div>
            <div class="col-lg-12">
              <!-- <div class="form-group">
                <label class="form-control-label">Document File:</label>
                <input class="form-control" id="itemDocFile" type="file" name="docFile" placeholder="Upload document file">
              </div> -->
              <!-- <div class="form-group"> -->
              <!-- <div class="form-group mg-b-10-force parsley-select">
                  <label class="form-control-label">Document File:</label>
                  <div class="input-group" id="docFileBtn">
                    <span class="input-group-addon"><i class="icon fa fa-upload tx-16 lh-0 op-6"></i></span>
                    <input type="text" class="form-control" id="itemDocFile" name="">
                  </div>
                </div> -->
              <!-- </div> -->

              <div class="form-group mg-b-10-force parsley-select">
                <label class="form-control-label">Document File:</label>
                <div class="input-group" id="docFileBoxEdit" style="cursor:pointer; position:relative;">
                  <span class="input-group-addon">
                    <i class="icon fa fa-upload tx-16 lh-0 op-6"></i>
                  </span>
                  <input type="text" id="docFileTextEdit" name="docFileTextEdit" class="form-control" placeholder="Choose file...">
                  <input type="file" id="docFileEdit" name="docFileEdit"
                    style="position:absolute; top:0; left:0; width:100%; height:100%; opacity:0; cursor:pointer; z-index:10;">
                </div>
              </div>
            </div>
            <div class="col-lg-12">
              <div class="form-group">
                <label class="form-control-label">Particular(s):</label>
                <input class="form-control" id="itemParticular" type="text" name="particular" placeholder="Enter particular(s)">
              </div>
            </div>
          </div><!-- row -->
        </div>
      </div>
      <div class="modal-footer">
        <button type="submit" id="editSaveBtn" disabled class="btn btn-info mg-r-5">Save</button>
        <button class="btn btn-danger" data-dismiss="modal">Cancel</button>
      </div>
    </div>
  </form>
</div>

<div id="modalCommHistory" data-backdrop="static" class="modal fade">
  <div class="modal-dialog modal-lg" role="document">

  </div>
</div><!-- modal -->

<!-- Bootstrap Toast -->
<?php if (isset($_SESSION['toast_success'])): ?>
  <div aria-live="polite" aria-atomic="true" style="position: fixed; bottom: 1rem; right: 1rem; z-index: 2000;">
    <div id="successToast" class="toast hide" data-delay="3000" data-autohide="true" style="min-width: 250px;">
      <div class="toast-header bg-success text-white" style="text-align: center;">
        <strong class="mr-auto">Success</strong>
        <button type="button" class="ml-2 mb-1 close text-white mr-2" data-dismiss="toast" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="toast-body" style="text-align: center; background-color: #34495e"></div>
    </div>
  </div>

  <script>
    $(document).ready(function() {
      $('#successToast .toast-body').text("<?= $_SESSION['toast_success'] ?>");
      $('#successToast').fadeIn(200).toast('show');
      setTimeout(() => $('#successToast').fadeOut(400), 3000);
    });
  </script>
  <?php unset($_SESSION['toast_success']); ?>
<?php endif; ?>

<!-- <script>
  // Click Upload button triggers hidden input
  $("#docFileBtn").on("click", function() {
    $("#docFile").click();
  });

  // When file is selected
  $("#docFile").on("change", function() {
    let file = this.files[0];

    if (file) {
      $("#itemDocFile").val(file.name);
      // $("#docFileBtn").hide(); // Hide upload button
      // $("#cancelFileBtn").show(); // Show cancel button
    }
  });

  // Cancel button clears file selection
  $("#cancelFileBtn").on("click", function() {
    $("#docFile").val(""); // Clear file input
    $("#fileName").text(""); // Clear filename
    $("#cancelFileBtn").hide(); // Hide cancel button
    $("#docFileBtn").show(); // Show upload button again
  });
</script> -->

<!-- <script>
  // Click Upload button triggers hidden input
  $("#docFileBtn1").on("click", function() {
    console.log('1111111111111111')
    $("#doc1File").click();
  });
  $("#docFileBtn").on("click", function() {
    console.log('222222222222222')
    $("#docFile").click();
  });

  // When file is selected
  $("#docFile").on("change", function() {
    let file = this.files[0];

    if (file) {
      $("#itemDocFile").val(file.name);
      // $("#docFileBtn").hide(); // Hide upload button
      // $("#cancelFileBtn").show(); // Show cancel button
    }
  });

  // Cancel button clears file selection
  $("#cancelFileBtn").on("click", function() {
    $("#docFile").val(""); // Clear file input
    $("#fileName").text(""); // Clear filename
    $("#cancelFileBtn").hide(); // Hide cancel button
    $("#docFileBtn").show(); // Show upload button again
  });
</script> -->

<script>
  // Trigger file picker when clicking anywhere in the box
  $(document).on("click", ".doc-file-wrapper", function() {
    $("#docFileCreate").trigger("click");
  });

  $("#docFileCreate").on("change", function() {
    let fileName = this.files.length ? this.files[0].name : "";
    $("#docFileTextCreate").val(fileName);
  });
</script>

<script>
  // Trigger file picker when clicking anywhere in the box
  $(document).on("click", ".doc-file-wrapper", function() {
    $("#docFileEdit").trigger("click");
  });

  $("#docFileEdit").on("change", function() {
    let fileName = this.files.length ? this.files[0].name : "";
    $("#docFileTextEdit").val(fileName);
  });
</script>

<?php require base_path('views/partials/footer.php') ?>