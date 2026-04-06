<?php require base_path('views/partials/head.php') ?>
<?php require base_path('views/partials/nav.php') ?>

<!-- Content Area -->
<!-- <div class="container"> -->
<div class="pd-10 bg-gray-800 mg-t-50">
  <ul class="nav nav-white-800 flex-column flex-md-row justify-content-center" role="tablist">
    <!-- <li class="nav-item"><a class="nav-link" id="commTab" style="cursor: pointer;" href="#communication" onclick="openTab('communication')" data-toggle="tab" role="tab">Communication</a></li> -->
    <li class="nav-item"><a class="nav-link active" id="usersTab" style="cursor: pointer;" href="#users" onclick="openTab('users')" data-toggle="tab" role="tab">Users</a></li>
    <!-- <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#" role="tab">Tab 3</a></li>
    <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#" role="tab">Tab 4</a></li>
    <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#" role="tab">Tab 5</a></li>
    <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#" role="tab">Tab 6</a></li> -->
  </ul>

  <div class="tab-content">
    <!-- <div id="communication" class="tab-pane fade show active" role="tabpanel"></div> -->
    <div id="users" class="tab-pane fade show active" role="tabpanel"></div>
  </div>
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

<script>
  function loadParsley() {
    var parsley = document.createElement('script')
    parsley.setAttribute('src', './template/lib/parsleyjs/parsley.js')
    document.head.appendChild(parsley)
  }

  // function loadCommDtb() {
  //   loadParsley()

  //   var table = $('#dtbComm').DataTable({
  //     responsive: true,
  //     autoWidth: true,
  //     lengthChange: false,
  //     language: {
  //       searchPlaceholder: 'Search...',
  //       sSearch: ''
  //     },
  //     order: [
  //       [0, 'desc'],
  //       [1, 'desc']
  //     ],
  //     columnDefs: [{
  //         // width: '5px',
  //         className: 'max-col-0',
  //         orderable: false,
  //         targets: 0
  //       },
  //       {
  //         // width: '5px',
  //         className: 'max-col-1',
  //         orderable: false,
  //         targets: 1
  //       },
  //       {
  //         // width: '5px',
  //         className: 'max-col-2',
  //         orderable: false,
  //         targets: 2
  //       },
  //       {
  //         // width: '300px',
  //         className: 'max-col-3',
  //         orderable: false,
  //         targets: 3
  //       },
  //       {
  //         // width: '5px',
  //         className: 'max-col-4',
  //         orderable: false,
  //         targets: 4
  //       },
  //       {
  //         // width: '200px',
  //         className: 'max-col-5',
  //         orderable: false,
  //         targets: 5
  //       },
  //       {
  //         // width: '900px',
  //         className: 'max-col-6',
  //         orderable: false,
  //         targets: 6
  //       },
  //       {
  //         // width: '400px',
  //         className: 'max-col-7',
  //         orderable: false,
  //         targets: 7
  //       },
  //       {
  //         visible: false,
  //         targets: [8]
  //       },
  //       {
  //         // width: '5px',
  //         className: 'max-col-9',
  //         orderable: false,
  //         targets: 9
  //       },
  //       {
  //         // width: '5px',
  //         className: 'max-col-10',
  //         orderable: false,
  //         targets: 10
  //       },
  //     ],
  //     dom: 'Bfrtip',
  //     buttons: [{
  //       extend: 'excelHtml5',
  //       text: '<i class="fa fa-file-excel-o" style="color: green" title="Export to Excel"></i>',
  //       className: 'btn btn-link btn-sm export-excel-btn ml-2',
  //       title: 'Incoming Documents Received',
  //       exportOptions: {
  //         columns: [0, 1, 2, 3, 4, 5, 6, 7],
  //         rows: function(idx, data, node) {
  //           console.log(data[8])
  //           // data[8] corresponds to column index 8
  //           return data[8] !== '1';
  //         }
  //       }
  //     }],
  //     initComplete: function(settings, json) {
  //       $("#dtbComm").wrap("<div style='overflow: auto; display: block; width: 100%; position: relative;'></div>");
  //     }
  //   });

  //   $('#dtbComm_filter')
  //     .addClass('d-flex justify-content-between align-items-center w-100')
  //     .append('<div class="ml-2 d-flex align-items-center" id="actionButtons">' +
  //       '<i title="Create new item" data-toggle="modal" data-target="#modalCreate" class="fa fa-plus" style="cursor: pointer; font-size: 18px;"></i>' +
  //       '</div>');

  //   table.buttons().container().appendTo('#actionButtons');
  // }

  function loadUsersDtb() {
    loadParsley()
    $('#dtbUsers').DataTable({
      pageLength: 6,
      responsive: true,
      autoWidth: false,
      // scrollX: true,
      lengthChange: false,
      // bAutoWidth: true,
      language: {
        searchPlaceholder: 'Search...',
        sSearch: '',
        // lengthMenu: '_MENU_ items/page',
      },
      // ordering: false,
      order: [
        [0, 1, 'desc']
      ],
      columnDefs: [{
        orderable: false,
        targets: [2, 3, 4, 5] // disable sort buttons of these columns
      }],
      "initComplete": function(settings, json) {
        $("#dtbUsers").wrap("<div style='overflow:auto; width:100%;position:relative;'></div>");
      },
    });
  }

  function openTab(tabName) {
    document.querySelectorAll('.tab-pane').forEach(div => {
      div.classList.remove('show', 'active');
    });

    divId = document.getElementById(tabName);

    divId.classList.add('show', 'active')
    
    if (tabName === 'users') {
      fetch('/users')
        .then(response => response.text())
        .then(data => {
          document.getElementById('users').innerHTML = data;
          loadUsersDtb()
        });
    }
  }

  $(document).ready(function() {
    fetch('/users')
      .then(response => response.text())
      .then(data => {
        document.getElementById('users').innerHTML = data;
        loadUsersDtb()
      })
  });
</script>

<?php require base_path('views/partials/footer.php') ?>