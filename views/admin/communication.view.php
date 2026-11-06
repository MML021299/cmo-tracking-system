<?php require base_path('views/partials/head.php') ?>
<?php require base_path('views/partials/nav.php') ?>

<div class="sl-mainpanel" style="padding: 5px;">
  <!-- <div class="sl-pagebody"> -->
  <div class="card pd-20 pd-sm-40" style="border-radius: 20px; width: 100%;">
    <div class="table-responsive">
      <table id="dtbComm1" class="table display dt-responsive nowrap">
        <thead>
          <tr>
            <th class="wd-5p" style="cursor: default;">Date Received</th>
            <th class="wd-5p" style="cursor: default;">Time Received/Transmitted</th>
            <th class="wd-5p">Received/Created</th>
            <th class="wd-5p">Reference Code</th>
            <th class="wd-5p">Document Type</th>
            <th class="wd-5p">Office</th>
            <th class="wd-5p">Particular</th>
            <th class="wd-5p">Action Taken</th>
            <th class="wd-5p">Deleted</th>
            <th class="wd-5p" style="text-align: center;">Doc Info</th>
            <th class="wd-5p"></th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($communication as $item):
            $editFields = [
              'id' => $item['id'],
              'receiver' => $item['receiver'],
              'reference_code' => $item['reference_code'],
              'document' => $item['document_type'],
              'office' => $item['office'],
              'particular' => $item['particular'],
              'action_taken' => $item['action_taken'],
            ];

            $jsonEditFields = json_encode($editFields, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE)
          ?>
            <tr id=<?= $item['id'] ?> key=<?= $item['id'] ?> style="<?= $item['is_deleted'] ? 'background-color: #ffd4d8' : '' ?>">
              <td title="<?= substr($item['date_created'], 0, 10) ?>" style="<?= $item['is_deleted'] ? 'background-color: #ffd4d8' : '' ?>"><?= substr($item['date_created'], 0, 10) ?></td>
              <td title="<?= substr($item['date_created'], 11, 8) ?>" style="<?= $item['is_deleted'] ? 'background-color: #ffd4d8' : '' ?>"><?= substr($item['date_created'], 11, 8) ?></td>
              <td title="<?= $item['receiver'] ?>"><?= $item['receiver'] ?></td>
              <td title="<?= $item['reference_code'] ?>"><?= $item['reference_code'] ?></td>
              <td title="<?= $item['document_type'] ?>"><?= $item['document_type'] ?></td>
              <td title="<?= $item['office'] ?>"><?= $item['office'] ?></td>
              <td title="<?= $item['particular'] ?>"><?= $item['particular'] ?></td>
              <td title="<?= $item['action_taken'] ?>"><?= $item['action_taken'] ?></td>
              <td><?= $item['is_deleted'] ?></td>
              <td>
                <button class="openCommModalHistory btn btn-secondary table-btn" data-toggle="modal" data-target="#modalCommHistory" data-id="<?= $item['id'] ?>">View</button>
                <?php if ($item['is_deleted']) : ?>
                  <button title="You cannot update this deleted item" class="btn btn-secondary table-btn" disabled style="pointer-events: auto;">Update</button>
                <?php else : ?>
                  <button class="openCommModalUpdate btn btn-secondary table-btn" data-toggle="modal" data-target="#modalCommUpdate" data-item='<?= $jsonEditFields ?>'>Update</button>
                <?php endif ?>
              </td>
              <td>
                <?php if ($item['is_deleted']) : ?>
                  <!-- <i title="You cannot edit this item" style="color: lightgray;" class="icon ion-edit mr-3 openCommModalEdit"></i> -->
                  <i title="Restore" class="icon ion-refresh openCommModalRestore" data-toggle="modal" data-target="#modalRestore" data-id="<?= $item['id']; ?>" style="cursor: pointer; font-size: x-large"></i>
                <?php else : ?>
                  <!-- <i title="Edit" class="icon ion-edit mr-3 openCommModalEdit" data-toggle="modal" data-target="#modalAdminEdit" data-item='<?= $jsonEditFields ?>' style="cursor:pointer"></i> -->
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

<div id="modalCreate" data-backdrop="static" class="modal fade">
  <form action="/communication/create" method="POST" id="formCommCreate" class="modal-dialog modal-lg" role="document" data-parsley-validate>
    <div class="modal-content tx-size-sm">
      <div class="card pd-20 pd-sm-40">
        <h6 class="card-body-title mg-b-20 mg-sm-b-30">Create new item</h6>
        <div class="form-layout">
          <div class="row mg-b-25">
            <div class="col-lg-3">
              <div class="form-group mg-b-10-force">
                <label class="form-control-label">Date: <span class="tx-danger">*</span></label>
                <div class="input-group">
                  <span class="input-group-addon"><i class="icon ion-calendar tx-16 lh-0 op-6"></i></span>
                  <input type="text" class="form-control fc-datepicker" id="date" name="date" required data-parsley-pattern="^\d{4}-\d{2}-\d{2}$"
                    data-parsley-pattern-message="Date must be in YYYY-MM-DD format." placeholder="YYYY-MM-DD">
                </div>
              </div>
            </div>
            <div class="col-lg-3">
              <div class="form-group mg-b-10-force">
                <label class="form-control-label">Time: <span class="tx-danger">*</span></label>
                <div class="input-group">
                  <span class="input-group-addon"><i class="icon ion-clock tx-16 lh-0 op-6"></i></span>
                  <input type="text" class="form-control timepickerCreate" id="time" name="time" required data-parsley-timeformat placeholder="00:00">
                </div>
              </div>
            </div>
            <div class="col-lg-6">
              <div class="form-group mg-b-10-force">
                <label class="form-control-label">Received/Created:</label>
                <input list="receivers" name="received_by" class="form-control" placeholder="Choose or type receiver">
                <datalist id="receivers">
                  <option value="DAACO,D.">
                  <option value="VIARINO,A.">
                  <option value="PAHAYAHAY,K.">
                  <option value="ALICABA,E.">
                  <option value="LOZANO,G.">
                  <option value="PENAFLOR,E.">
                  <option value="SORIMA,Q.">
                  <option value="LADRERA,F.">
                </datalist>
              </div>
            </div>
            <div class="col-lg-6">
              <div class="form-group mg-b-10-force parsley-select">
                <label class="form-control-label">Reference Code:</label>
                <input class="form-control" id="reference_code" type="text" name="reference_code" required placeholder="Enter reference code">
              </div>
            </div>
            <div class="col-lg-6">
              <div class="form-group mg-b-10-force parsley-select" id="docSelect">
                <label class="form-control-label">Document Type:</label>
                <input class="form-control" id="document" type="text" name="document" required placeholder="Enter document type">
              </div>
            </div>
            <div class="col-lg-12">
              <div class="form-group mg-b-10-force">
                <label class="form-control-label">Office:</label>
                <input class="form-control" id="office" type="text" name="office" required placeholder="Enter office">
              </div>
            </div>
            <div class="col-lg-12">
              <div class="form-group">
                <label class="form-control-label">Particular:</label>
                <input class="form-control" id="particular" type="text" name="particular" required placeholder="Enter particular">
              </div>
            </div>
            <div class="col-lg-12">
              <div class="form-group">
                <label class="form-control-label">Comment (optional):</label>
                <input class="form-control" id="comment" type="text" name="comment" placeholder="Enter comment">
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
      <form action="/communication" method="POST">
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
      <form action="/communication/restore" method="POST">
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
<!-- <div id="modalEdit" data-backdrop="static" class="modal fade">
  <form action="/communication/edit" id="commEditForm" method="POST" class="modal-dialog modal-lg" role="document" data-parsley-validate>
    <input type="hidden" name="_method" value="PATCH">
    <input type="hidden" name="id" id="itemIdEdit">
    <input type="hidden" name="userEditor" value="<?= $_SESSION['user']['user_id'] ?>">
    <div class="modal-content tx-size-sm">
      <div class="card pd-20 pd-sm-40">
        <h6 class="card-body-title mg-b-20 mg-sm-b-30">Edit item</h6>
        <div class="form-layout">
          <div class="row mg-b-25">
            <div class="col-lg-4">
              <div class="form-group mg-b-10-force">
                <label class="form-control-label">Received/Created:</label>
                <select class="form-control select2" id="itemReceiver" name="receiver" required data-placeholder="Choose receiver">
                  <option value="Daaco">Daaco</option>
                  <option value="Viarino">Viarino</option>
                  <option value="Pahayahay">Pahayahay</option>
                  <option value="Alicase">Alicase</option>
                  <option value="Lozano">Lozano</option>
                </select>
              </div>
            </div>
            <div class="col-lg-4">
              <div class="form-group mg-b-10-force">
                <label class="form-control-label">Document Type:</label>
                <input class="form-control" id="itemDocument" type="text" name="document" required placeholder="Enter document">
              </div>
            </div>
            <div class="col-lg-4">
              <div class="form-group mg-b-10-force">
                <label class="form-control-label">Office:</label>
                <input class="form-control" id="itemOffice" type="text" name="office" required placeholder="Enter office">
              </div>
            </div>
            <div class="col-lg-12">
              <div class="form-group">
                <label class="form-control-label">Particular:</label>
                <input class="form-control" id="itemEditParticular" type="text" name="particular" required placeholder="Enter particular">
              </div>
            </div>
            <div class="col-lg-12">
              <div class="form-group mg-b-10-force">
                <label class="form-control-label">Action Taken:</label>
                <input class="form-control" id="itemStatus" type="text" name="status" required placeholder="Enter action taken">
              </div>
            </div>
            <div class="col-lg-12">
              <div class="form-group mg-b-10-force">
                <label class="form-control-label">Comment (optional):</label>
                <input class="form-control" id="itemCommentEdit" type="text" name="comment" placeholder="Enter comment">
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="submit" id="editSaveBtn" class="btn btn-info mg-r-5">Save</button>
        <button class="btn btn-danger" data-dismiss="modal">Cancel</button>
      </div>
    </div>
  </form>
</div> -->

<div id="modalCommHistory" data-backdrop="static" class="modal fade">
  <div class="modal-dialog modal-lg" role="document">

  </div>
</div><!-- modal -->

<div id="modalCommUpdate" data-backdrop="static" class="modal fade">
  <form action="/communication/update" id="formCommUpdate" method="POST" class="modal-dialog modal-lg" role="document" data-parsley-validate>
    <input type="hidden" name="_method" value="PATCH">
    <input type="hidden" name="id" id="itemIdUpdate">
    <input type="hidden" name="userEditor" value="<?= $_SESSION['user']['user_id'] ?>">
    <div class="modal-content tx-size-sm">
      <div class="card pd-20 pd-sm-40 pd-b-5-force">
        <h6 class="card-body-title mg-b-20 mg-sm-b-30">Update Item</h6>
        <div class="form-layout">
          <div class="row mg-b-25">
            <div class="col-lg-12">
              <div class="form-group">
                <label class="form-control-label">Particular: </label>
                <input class="form-control" id="itemUpdateParticular" type="text" disabled name="particular">
              </div>
            </div>
            <div class="col-lg-3">
              <div class="form-group mg-b-10-force">
                <label class="form-control-label">Date: <span class="tx-danger">*</span></label>
                <div class="input-group">
                  <span class="input-group-addon"><i class="icon ion-calendar tx-16 lh-0 op-6"></i></span>
                  <input type="text" class="form-control fc-datepicker" name="date_processed" required data-parsley-pattern="^\d{4}-\d{2}-\d{2}$"
                    data-parsley-pattern-message="Date must be in YYYY-MM-DD format." placeholder="YYYY-MM-DD">
                </div>
              </div>
            </div>
            <div class="col-lg-3">
              <div class="form-group mg-b-10-force">
                <label class="form-control-label">Time: <span class="tx-danger">*</span></label>
                <div class="input-group">
                  <span class="input-group-addon"><i class="icon ion-clock tx-16 lh-0 op-6"></i></span>
                  <input type="text" class="form-control timepickerUpdate" value="new Date()" name="time_processed" required data-parsley-timeformat="" placeholder="00:00">
                </div>
              </div>
            </div>
            <div class="col-lg-6">
              <div class="form-group mg-b-10-force">
                <label class="form-control-label">Received/Created (optional):</label>
                <input list="receivers" name="received_by" class="form-control" placeholder="Choose or type receiver">
                <datalist id="receivers">
                  <option value="DAACO,D.">
                  <option value="VIARINO,A.">
                  <option value="PAHAYAHAY,K.">
                  <option value="ALICABA,E.">
                  <option value="LOZANO,G.">
                  <option value="PENAFLOR,E.">
                  <option value="SORIMA,Q.">
                  <option value="LADRERA,F.">
                </datalist>
              </div>
            </div>
            <div class="col-lg-4">
              <div class="form-group mg-b-10-force">
                <label class="form-control-label">Reference Code:</label>
                <input class="form-control" type="text" name="reference_code" required placeholder="Enter reference code">
              </div>
            </div>
            <div class="col-lg-4">
              <div class="form-group mg-b-10-force">
                <label class="form-control-label">Office:</label>
                <input class="form-control" type="text" name="office" required placeholder="Enter office">
              </div>
            </div>
            <div class="col-lg-4">
              <div class="form-group mg-b-10-force parsley-select" id="docSelect">
                <label class="form-control-label">Document Type:</label>
                <input class="form-control" id="document" type="text" name="document_type" required placeholder="Enter document type">
              </div>
            </div>
            <div class="col-lg-12">
              <div class="form-group mg-b-10-force">
                <label class="form-control-label">Action Taken:</label>
                <input class="form-control" type="text" name="action_taken" placeholder="Enter action taken">
              </div>
            </div>
            <div class="col-lg-12">
              <div class="form-group mg-b-10-force">
                <label class="form-control-label">Comment (optional):</label>
                <input class="form-control" type="text" name="comment" placeholder="Enter comment">
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer pd-t-0">
        <button type="submit" class="btn btn-info mg-r-5">Save</button>
        <button class="btn btn-danger" data-dismiss="modal">Cancel</button>
      </div>
    </div>
  </form>
</div>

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

<?php require base_path('views/partials/footer.php') ?>