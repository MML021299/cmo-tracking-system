<div class="sl-pagebody" style="width: auto;">
  <div class="card pd-20 pd-sm-40" style="border-radius: 20px;">
    <div style="width: 60%; align-self:center" class="table-wrapper table-responsive">
      <table id="dtbUsers" class="table display responsive nowrap">
        <thead>
          <tr>
            <th class="wd-5p">First Name</th>
            <th class="wd-5p">Last Name</th>
            <th class="wd-5p">Username</th>
            <th class="wd-5p">Status</th>
            <th class="wd-5p">Action</th>
            <th class="wd-5p">Remarks</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($users as $user):
            $editFields = [
              'id' => $user['id'],
              'firstName' => $user['first_name'],
              'lastName' => $user['last_name'],
              'username' => $user['username'],
              'userStatus' => $user['status'],
              'is_admin' => $user['is_admin']
            ];

            $jsonEditFields = json_encode($editFields, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE);

            // Check if user has activity within 3 minutes
            $isOnline = $user['last_activity'] && (strtotime($user['last_activity']) >= (time() - 3 * 60));
          ?>
            <tr key=<?= $user['id'] ?>>
              <td><?= $user['first_name'] ?></td>
              <td><?= $user['last_name'] ?></td>
              <td><?= $user['username'] ?></td>
              <td class="tx-12">
                <?php if ($isOnline): ?>
                  <span class="square-8 bg-success mg-r-5 rounded-circle"></span> Online
                <?php else: ?>
                  <span class="square-8 bg-danger mg-r-5 rounded-circle"></span> Offline
                <?php endif; ?>
              </td>
              <td>
                <i title="View" class="fa fa-eye mr-3 openModalView" data-toggle="modal" data-target="#modalView" data-item='<?= $jsonEditFields ?>' style="cursor:pointer"></i>
                <i title="Edit" class="icon ion-edit mr-3 openUserModalEdit" data-toggle="modal" data-target="#modalUserEdit" data-item='<?= $jsonEditFields ?>' style="cursor:pointer"></i>
                <i title="Delete" class="icon ion-trash-a openUserModalDelete" data-toggle="modal" data-target="#modalUserDelete" data-id="<?= $user['id']; ?>" style="cursor: pointer;"></i>
              </td>
              <td>
                <?php if ($user['status'] === 'Inactive') : ?>
                  <button style="width: 80px;" data-toggle="modal" data-target="#modalApprove" data-id="<?= $user['id']; ?>" class="btn btn-success openModalApprove">Approve</button>
                <?php else : ?>
                  <button style="width: 80px;" data-toggle="modal" data-target="#modalDisable" data-id="<?= $user['id']; ?>" class="btn btn-danger openModalDisable">Disable</button>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div><!-- table-wrapper -->
  </div><!-- card -->
</div><!-- sl-pagebody -->
<!-- sl-mainpanel -->
<!-- ########## END: MAIN PANEL ########## -->

<!-- approve modal -->
<div id="modalApprove" data-backdrop="static" class="modal fade">
  <div class="modal-dialog modal-sm" role="document">
    <div class="modal-content bd-0 tx-14">
      <form action="/users/approve" method="POST">
        <div class="modal-header pd-x-20">
          <h6 class="tx-14 mg-b-0 tx-uppercase tx-inverse tx-bold">Confirmation</h6>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body pd-20">
          <p class="mg-b-5">Are you sure you want to approve this user?</p>
        </div>
        <div class="modal-footer justify-content-center">
          <input type="hidden" name="_method" value="PATCH">
          <input type="hidden" name="user_id" id="itemIdApprove">
          <button type="submit" class="btn btn-info pd-x-20">Yes</button>
          <button type="button" class="btn btn-danger pd-x-20" data-dismiss="modal">No</button>
        </div>
      </form>
    </div>
  </div><!-- modal-dialog -->
</div><!-- modal -->

<!-- disable modal -->
<div id="modalDisable" data-backdrop="static" class="modal fade">
  <div class="modal-dialog modal-sm" role="document">
    <div class="modal-content bd-0 tx-14">
      <form action="/users/disable" method="POST">
        <div class="modal-header pd-x-20">
          <h6 class="tx-14 mg-b-0 tx-uppercase tx-inverse tx-bold">Confirmation</h6>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body pd-20">
          <p class="mg-b-5">Are you sure you want to disable this user?</p>
        </div>
        <div class="modal-footer justify-content-center">
          <input type="hidden" name="_method" value="PATCH">
          <input type="hidden" name="user_id" id="itemIdDisable">
          <button type="submit" class="btn btn-info pd-x-20">Yes</button>
          <button type="button" class="btn btn-danger pd-x-20" data-dismiss="modal">No</button>
        </div>
      </form>
    </div>
  </div><!-- modal-dialog -->
</div><!-- modal -->

<!-- delete modal -->
<div id="modalUserDelete" data-backdrop="static" class="modal fade">
  <div class="modal-dialog modal-sm" role="document">
    <div class="modal-content bd-0 tx-14">
      <form action="/users" method="POST">
        <div class="modal-header pd-x-20">
          <h6 class="tx-14 mg-b-0 tx-uppercase tx-inverse tx-bold">Confirmation</h6>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body pd-20">
          <p class="mg-b-5">Are you sure you want to delete this user?</p>
        </div>
        <div class="modal-footer justify-content-center">
          <input type="hidden" name="_method" value="DELETE">
          <input type="hidden" name="item_id" id="itemUserIdDelete">
          <button type="submit" class="btn btn-info pd-x-20">Yes</button>
          <button type="button" class="btn btn-danger pd-x-20" data-dismiss="modal">No</button>
        </div>
      </form>
    </div>
  </div><!-- modal-dialog -->
</div><!-- modal -->

<!-- edit modal -->
<div id="modalUserEdit" data-backdrop="static" class="modal fade">
  <form action="/users/update" method="POST" id="editForm" class="modal-dialog modal-lg" role="document" data-parsley-validate>
    <input type="hidden" name="_method" value="PATCH">
    <input type="hidden" name="id" id="itemUserIdEdit">
    <input type="hidden" name="user" value="<?= $_SESSION['user']['user_id'] ?>">
    <div class="modal-content tx-size-sm">
      <div class="card pd-20 pd-sm-40">
        <h6 class="card-body-title mg-b-20 mg-sm-b-30">Edit User</h6>
        <div class="form-layout">
          <div class="row mg-b-25">
            <div class="col-lg-4">
              <div class="form-group">
                <label class="form-control-label">First Name: <span class="tx-danger">*</span></label>
                <input class="form-control" id="itemFirstNameEdit" type="text" required name="firstName" placeholder="Enter First Name">
              </div>
            </div>
            <div class="col-lg-4">
              <div class="form-group">
                <label class="form-control-label">Last Name: <span class="tx-danger">*</span></label>
                <input class="form-control" id="itemLastNameEdit" type="text" required name="lastName" placeholder="Enter Last Name">
              </div>
            </div>
            <div class="col-lg-4">
              <div class="form-group">
                <label class="form-control-label">Username: <span class="tx-danger">*</span></label>
                <input class="form-control" id="itemUsernameEdit" type="text" required name="username" placeholder="Enter username">
              </div>
            </div>
            <div class="col-lg-4">
              <div class="form-group mg-b-10-force">
                <label class="form-control-label">Is Admin: <span class="tx-danger">*</span></label>
                <select class="form-control select2" id="itemUserIs_admin" name="is_admin" required data-placeholder="Choose option">
                  <option value=1>True</option>
                  <option value=0>False</option>
                </select>
              </div>
            </div>
            <div class="form-group col-lg-12" style="margin-top: 20px;">
              <label>
                <input type="checkbox" id="changePasswordToggle"> Change Password
              </label>
            </div>
            <div id="passwordFields" style="display: none; margin-left: 15px">
              <div class="form-group">
                <label for="newPassword">New Password: <span style="color:red;">*</span></label>
                <input type="password" class="form-control" id="newPassword" name="newPassword" data-parsley-required=false data-parsley-passwordequalto="#confirmPassword" placeholder="Enter new password">
              </div>
              <div class="form-group ml-2">
                <label for="confirmPassword">Confirm Password: <span style="color:red;">*</span></label>
                <input type="password" class="form-control" id="confirmPassword" name="confirmPassword" data-parsley-required=false data-parsley-passwordequalto="#newPassword" placeholder="Confirm new password">
              </div>
            </div>
          </div><!-- row -->
        </div><!-- form-layout -->
      </div><!-- card -->
      <div class="modal-footer">
        <button type="submit" id="editSaveBtn" class="btn btn-info mg-r-5">Save</button>
        <button class="btn btn-danger" data-dismiss="modal">Cancel</button>
      </div>
    </div>
  </form>
</div><!-- modal -->

<div id="modalView" data-backdrop="static" class="modal fade">
  <form class="modal-dialog modal-lg" role="document">
    <div class="modal-content tx-size-sm">
      <div class="card pd-20 pd-sm-40">
        <h6 class="card-body-title mg-b-20 mg-sm-b-30">View User</h6>
        <div class="form-layout">
          <div class="row mg-b-25">
            <div class="col-lg-4">
              <div class="form-group">
                <label class="form-control-label">First Name:</label>
                <input class="form-control" id="itemFirstNameView" type="text" disabled>
              </div>
            </div>
            <div class="col-lg-4">
              <div class="form-group">
                <label class="form-control-label">Last Name:</label>
                <input class="form-control" id="itemLastNameView" type="text" disabled>
              </div>
            </div>
            <div class="col-lg-4">
              <div class="form-group">
                <label class="form-control-label">Username:</label>
                <input class="form-control" id="itemUsernameView" type="text" disabled>
              </div>
            </div>
            <div class="col-lg-4">
              <div class="form-group">
                <label class="form-control-label">Status:</label>
                <input class="form-control" id="itemUserStatusView" type="text" disabled>
              </div>
            </div>
            <div class="col-lg-4">
              <div class="form-group">
                <label class="form-control-label">Is Admin:</label>
                <select class="form-control" id="itemis_admin" name="is_admin" disabled>
                  <option value=1>True</option>
                  <option value=0>False</option>
                </select>
              </div>
            </div>
          </div><!-- row -->
        </div><!-- form-layout -->
      </div><!-- card -->
      <div class="modal-footer">
        <button class="btn btn-danger" data-dismiss="modal">Close</button>
      </div>
    </div>
  </form>
</div><!-- modal -->