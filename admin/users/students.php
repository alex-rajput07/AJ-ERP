<?php

if (isset($_GET['action'])) {
  $user = [];


  if (!empty($_GET['id'])) {
    $user = get_user_data($_GET['id'], false);
  }

  $name = isset($user['name']) ? $user['name'] : '';
  $dob = isset($user['dob']) ? $user['dob'] : '';
  $mobile = isset($user['mobile']) ? $user['mobile'] : '';
  $email = isset($user['email']) ? $user['email'] : '';
  $address = isset($user['address']) ? $user['address'] : '';
  $country = isset($user['country']) ? $user['country'] : '';
  $state = isset($user['state']) ? $user['state'] : '';
  $state = isset($user['state']) ? $user['state'] : '';
  $zip = isset($user['zip']) ? $user['zip'] : '';
  $gender = isset($user['gender']) ? $user['gender'] : '';
  $religion = isset($user['religion']) ? $user['religion'] : '';
  $category = isset($user['category']) ? $user['category'] : '';

  $father_name = isset($user['father_name']) ? $user['father_name'] : '';
  $father_mobile = isset($user['father_mobile']) ? $user['father_mobile'] : '';
  $mother_name = isset($user['mother_name']) ? $user['mother_name'] : '';
  $mother_mobile = isset($user['mother_mobile']) ? $user['mother_mobile'] : '';
  $parents_address = isset($user['parents_address']) ? $user['parents_address'] : '';
  $parents_country = isset($user['parents_country']) ? $user['parents_country'] : '';
  $parents_state = isset($user['parents_state']) ? $user['parents_state'] : '';
  $parents_zip = isset($user['parents_zip']) ? $user['parents_zip'] : '';

  $school_name = isset($user['school_name']) ? $user['school_name'] : '';
  $previous_class = isset($user['previous_class']) ? $user['previous_class'] : '';
  $status = isset($user['status']) ? $user['status'] : '';
  $total_marks = isset($user['total_marks']) ? $user['total_marks'] : '';
  $obtain_mark = isset($user['obtain_mark']) ? $user['obtain_mark'] : '';
  $previous_percentage = isset($user['previous_percentage']) ? $user['previous_percentage'] : '';

  $class_d = isset($user['class']) ? $user['class'] : '';
  $section_d = isset($user['section']) ? $user['section'] : '';
  $subject_streem = isset($user['subject_streem']) ? $user['subject_streem'] : '';
  $doa = isset($user['doa']) ? $user['doa'] : date('Y-m-d');


  $photo = isset($user['photo']) ? $user['photo'] : '';
  $aadhar = isset($user['aadhar']) ? $user['aadhar'] : '';
  $prev_marksheet = isset($user['previous_marksheet']) ? $user['previous_marksheet'] : '';
  $previous_tc = isset($user['previous_tc']) ? $user['previous_tc'] : '';
  $enrollment_no = isset($user['enrollment_no']) ? $user['enrollment_no'] : '';


  if ('view' != $_GET['action']) :
    ?>
    <style>
      .wizard-container {
        padding: 2rem 1rem;
      }
      .wizard-progress {
        display: flex;
        justify-content: space-between;
        margin-bottom: 2rem;
        list-style: none;
        padding: 0;
      }
      .wizard-progress-item {
        flex: 1;
        text-align: center;
        position: relative;
        color: #adb5bd;
        font-weight: 600;
      }
      .wizard-progress-item:before {
        content: '';
        position: absolute;
        top: 50%;
        left: -50%;
        right: 50%;
        height: 2px;
        background-color: #dee2e6;
        z-index: -1;
      }
      .wizard-progress-item:first-child:before {
        display: none;
      }
      .wizard-progress-item.active {
        color: #007bff;
      }
      .wizard-progress-item.active:before {
        background-color: #007bff;
      }
      .wizard-step {
        display: none;
      }
      .wizard-step.active {
        display: block;
        animation: fadeIn 0.5s;
      }
      @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
      }
      .form-group label {
        font-weight: 600;
      }
      .form-control-file {
        border: 1px solid #ced4da;
        border-radius: .25rem;
        padding: .375rem .75rem;
      }
      .document-preview {
        width: 50px;
        height: 50px;
        object-fit: cover;
        border-radius: .25rem;
        border: 1px solid #dee2e6;
      }
    </style>

    <div class="card">
      <div class="card-header">
        <h3 class="card-title"><?php echo (isset($_GET['id']) && !empty($_GET['id'])) ? 'Edit' : 'Add'; ?> Student</h3>
      </div>
      <div class="card-body wizard-container" id="form-container">
        <ul class="wizard-progress">
          <li class="wizard-progress-item active">Admission Details</li>
          <li class="wizard-progress-item">Student Information</li>
          <li class="wizard-progress-item">Parents Information</li>
          <li class="wizard-progress-item">Documents & Review</li>
        </ul>

        <form action="" id="student-registration" method="post" enctype="multipart/form-data">

          <!-- Step 1: Admission Details -->
          <div class="wizard-step active">
            <fieldset class="border border-secondary p-3 form-group">
              <legend class="d-inline w-auto h6">Admission Details</legend>
              <div class="row">
                <div class="col-lg-3">
                  <div class="form-group">
                    <label for="class_id">Class</label>
                    <select name="class" id="class_id" class="form-control" required>
                      <option value="">Select Class</option>
                      <?php
                      $args = array('type' => 'class', 'status' => 'publish');
                      $classes = get_posts($args);
                      foreach ($classes as $class) {
                        $selected = ($class_d == $class->id) ? 'selected' : '';
                        echo '<option value="' . $class->id . '" ' . $selected . '>' . $class->title . '</option>';
                      } ?>
                    </select>
                  </div>
                </div>
                <div class="col-lg-3">
                  <div class="form-group" id="section-container">
                    <label for="section_id">Section</label>
                    <select required name="section" id="section_id" class="form-control">
                      <?php
                      if (!empty($section_d)) {
                        $sec = get_post(['id' => $section_d]);
                        echo '<option value="' . $section_d . '">' . $sec->title . '</option>';
                      } else {
                        echo '<option value="">-Select Section-</option>';
                      }
                      ?>
                    </select>
                  </div>
                </div>
                <div class="col-lg-3">
                  <div class="form-group">
                    <label for="doa">Date of Admission</label>
                    <input type="date" id="doa" class="form-control" placeholder="Date of Admission" name="doa" value="<?php echo $doa; ?>" required>
                  </div>
                </div>
                <div class="col-lg-3">
                  <div class="form-group">
                    <label for="enrollment_no">Enrollment No.</label>
                    <input type="text" id="enrollment_no" class="form-control" placeholder="Enrollment Number" name="enrollment_no" value="<?php echo $enrollment_no; ?>" readonly>
                    <small class="text-muted">Auto-generated on save.</small>
                  </div>
                </div>
              </div>
            </fieldset>
            <div class="text-right">
              <button type="button" class="btn btn-primary next-step">Next &rarr;</button>
            </div>
          </div>

          <!-- Step 2: Student Information -->
          <div class="wizard-step">
            <fieldset class="border border-secondary p-3 form-group">
              <legend class="d-inline w-auto h6">Student Information</legend>
              <div class="row">
                <div class="col-lg-12">
                  <div class="form-group">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" required class="form-control" placeholder="Full Name" name="name" value="<?php echo $name; ?>">
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                      <label for="gender">Gender</label>
                      <select name="gender" id="gender" class="form-control" required>
                      <?php
                      $genders = ['Male', 'Female','Other'];
                      foreach ($genders as $value) {
                        $selected = ($gender == $value) ? 'selected' : '';
                        echo '<option value="' . $value . '" ' . $selected . '>' . $value . '</option>';
                      } ?>
                      </select>
                  </div>
                </div>
                
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="dob">Date of Birth</label>
                    <input type="date" id="dob" required class="form-control" placeholder="DOB" name="dob" value="<?php echo $dob; ?>">
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="mobile">Mobile</label>
                    <input type="text" id="mobile" class="form-control" placeholder="Mobile Number" name="mobile" value="<?php echo $mobile; ?>">
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" class="form-control" placeholder="Email Address" name="email" value="<?php echo $email; ?>">
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="religion">Religion</label>
                    <select name="religion" id="religion" class="form-control">
                      <?php
                      $religions = ['Hindu', 'Muslim','Sikh', 'Christian','Jain','Buddhist','Other'];
                      foreach ($religions as $value) {
                        $selected = ($religion == $value) ? 'selected' : '';
                        echo '<option value="' . $value . '" ' . $selected . '>' . $value. '</option>';
                      } ?>
                    </select>
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="category">Category</label>
                    <select name="category" id="category" class="form-control">
                      <?php
                      $categories = ['General', 'OBC','SC','ST','EWS', 'Other'];
                      foreach ($categories as $value) {
                        $selected = ($category == $value) ? 'selected' : '';
                        echo '<option value="' . $value . '" ' . $selected . '>' . $value . '</option>';
                      } ?>
                    </select>
                  </div>
                </div>

                <!-- Address Fields -->
                <div class="col-lg-12">
                  <div class="form-group">
                    <label for="address">Address</label>
                    <input type="text" id="address" required class="form-control" placeholder="House No, Street, Area" name="address" value="<?php echo $address; ?>">
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="country">Country</label>
                    <input type="text" id="country" class="form-control" placeholder="Country" name="country" value="<?php echo !empty($country) ? $country : 'India'; ?>">
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="state">State</label>
                    <input type="text" id="state" class="form-control" placeholder="State" name="state" value="<?php echo $state; ?>">
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="zip">Pin/Zip Code</label>
                    <input type="text" id="zip" class="form-control" placeholder="Pin/Zip Code" name="zip" value="<?php echo $zip; ?>">
                  </div>
                </div>
              </div>
            </fieldset>
            <div class="d-flex justify-content-between">
              <button type="button" class="btn btn-secondary prev-step">&larr; Previous</button>
              <button type="button" class="btn btn-primary next-step">Next &rarr;</button>
            </div>
          </div>

          <!-- Step 3: Parents Information -->
          <div class="wizard-step">
            <fieldset class="border border-secondary p-3 form-group">
              <legend class="d-inline w-auto h6">Parents Information</legend>
              <div class="row">
                <div class="col-lg-6">
                  <div class="form-group">
                    <label for="father_name">Father's Name</label>
                    <input type="text" id="father_name" required class="form-control" placeholder="Father's Name" name="father_name" value="<?php echo $father_name; ?>">
                  </div>
                </div>
                <div class="col-lg-6">
                  <div class="form-group">
                    <label for="father_mobile">Father's Mobile</label>
                    <input type="text" id="father_mobile" class="form-control" placeholder="Father's Mobile" name="father_mobile" value="<?php echo $father_mobile; ?>">
                  </div>
                </div>
                <div class="col-lg-6">
                  <div class="form-group">
                    <label for="mother_name">Mother's Name</label>
                    <input type="text" id="mother_name" required class="form-control" placeholder="Mother's Name" name="mother_name" value="<?php echo $mother_name; ?>">
                  </div>
                </div>
                <div class="col-lg-6">
                  <div class="form-group">
                    <label for="mother_mobile">Mother's Mobile</label>
                    <input type="text" id="mother_mobile" class="form-control" placeholder="Mother's Mobile" name="mother_mobile" value="<?php echo $mother_mobile; ?>">
                  </div>
                </div>
                <!-- Address Fields -->
                <div class="col-lg-12">
                  <div class="form-group">
                    <label for="parents_address">Parents' Address</label>
                    <input type="text" id="parents_address" class="form-control" placeholder="Parents' Address (if different)" name="parents_address" value="<?php echo $parents_address; ?>">
                  </div>
                </div>
              </div>
            </fieldset>
            <div class="d-flex justify-content-between">
              <button type="button" class="btn btn-secondary prev-step">&larr; Previous</button>
              <button type="button" class="btn btn-primary next-step">Next &rarr;</button>
            </div>
          </div>

          <!-- Step 4: Documents & Review -->
          <div class="wizard-step">
            <fieldset class="border border-secondary p-3 form-group">
              <legend class="d-inline w-auto h6">Documentation</legend>
              <div class="row">
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="photo">Student's Photo</label>
                    <input type="file" id="photo" class="form-control-file" name="documention[photo]">
                    <?php if (!empty($photo)) { echo '<img class="mt-2 document-preview" src="../dist/uploads/student-docs/' . $photo . '">'; } ?>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="aadhar">Aadhaar Card</label>
                    <input type="file" id="aadhar" class="form-control-file" name="documention[aadhar_card]">
                    <?php if (!empty($aadhar)) { echo '<a href="../dist/uploads/student-docs/' . $aadhar . '" target="_blank" class="btn btn-sm btn-info mt-2">View Aadhaar</a>'; } ?>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="prev_marksheet">Previous Marksheet</label>
                    <input type="file" id="prev_marksheet" class="form-control-file" name="documention[previous_marksheet]">
                    <?php if (!empty($prev_marksheet)) { echo '<a href="../dist/uploads/student-docs/' . $prev_marksheet . '" target="_blank" class="btn btn-sm btn-info mt-2">View Marksheet</a>'; } ?>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="previous_tc">Previous Transfer Certificate (TC)</label>
                    <input type="file" id="previous_tc" class="form-control-file" name="documention[previous_tc]">
                    <?php if (!empty($previous_tc)) { echo '<a href="../dist/uploads/student-docs/' . $previous_tc . '" target="_blank" class="btn btn-sm btn-info mt-2">View TC</a>'; } ?>
                  </div>
                </div>
              </div>
            </fieldset>

            <input type="hidden" name="type" value="student">
            <input type="hidden" name="user_id" value="<?php echo !empty($_REQUEST['id']) ? $_REQUEST['id'] : 0; ?>">
            
            <div class="d-flex justify-content-between">
              <button type="button" class="btn btn-secondary prev-step">&larr; Previous</button>
              <button type="submit" name="submit" class="btn btn-success"><span id="loader" style='display:none'><i class="fas fa-circle-notch fa-spin"></i></span> Save Student</button>
            </div>
          </div>
        </form>
      </div>
    </div>

  <?php else : 

    include('../lib/std-proifle.php');
    endif; ?>
<?php  } else { ?>
  <!-- Info boxes -->
  <div class="card">
    <div class="card-header py-2">
      <h3 class="card-title">
        Students
      </h3>
      <div class="card-tools">
        <a href="#" data-toggle="modal" data-target="#user-import-modal" class="btn btn-info btn-xs"><i class="fa fa-upload mr-2"></i>Import</a>
        <a href="?user=<?php echo $_REQUEST['user'] ?>&action=add-new" class="btn btn-success btn-xs"><i class="fa fa-plus mr-2"></i>Add New Student</a>
      </div>
    </div>
    <div class="card-body">
      <div class="table-responsive bg-white">
        <table class="table table-bordered" id="users-table" width="100%">
          <thead>
            <tr>
              <th>Enrollment No.</th>
              <th>Photo</th>
              <th>Student's Name</th>
              <th>Class</th>
              <th>D.O.B.</th>
              <th>Father's Name</th>
              <th>D.O.A.</th>
              <th width="104">Actions</th>
            </tr>
          </thead>

        </table>

      </div>
    </div>
  </div>
  <!-- /.row -->
<?php } ?>

<script>
  jQuery(document).ready(function() {
    // Wizard navigation
    let currentStep = 0;
    const steps = $('.wizard-step');
    const progressItems = $('.wizard-progress-item');

    function showStep(index) {
      steps.removeClass('active').eq(index).addClass('active');
      progressItems.removeClass('active').each(function(i) {
        if (i <= index) {
          $(this).addClass('active');
        }
      });
      currentStep = index;
    }

    $('.next-step').on('click', function() {
      if (currentStep < steps.length - 1) {
        showStep(currentStep + 1);
      }
    });

    $('.prev-step').on('click', function() {
      if (currentStep > 0) {
        showStep(currentStep - 1);
      }
    });

    // DataTable initialization
    if (jQuery('#users-table').length > 0) {
      jQuery('#users-table').DataTable({
        "processing": true,
        "serverSide": true,
        "ajax": {
          "url": "ajax.php?user=student&action=get_users_details",
          "type": "POST"
        },
        "columns": [
          { "data": "enroll" },
          { "data": "photo", "orderable": false },
          { "data": "name" },
          { "data": "class", "orderable": false },
          { "data": "dob" },
          { "data": "father_name" },
          { "data": "doa" },
          { "data": "action", "orderable": false }
        ],
        "order": [[0, 'desc']],
        "pageLength": 10,
        "pagingType": "simple_numbers"
      });
    }

    // Form submission
    jQuery('#student-registration').on('submit', function(e) {
      e.preventDefault();
      var formdata = new FormData(this);
      jQuery.ajax({
        type: "post",
        url: "../actions/student-registration.php",
        data: formdata,
        cache: false,
        contentType: false,
        processData: false,
        beforeSend: function() {
          jQuery('#loader').show();
          jQuery('button[type="submit"]').prop('disabled', true);
        },
        success: function(response) {
          console.log(response);
          // Redirect on success
          location.href = 'user-account.php?user=student'; // Corrected URL
        },
        error: function(xhr, status, error) {
          console.error("AJAX Error: ", status, error);
          alert("An error occurred while saving the data. Please try again.");
        },
        complete: function() {
          jQuery('#loader').hide();
          jQuery('button[type="submit"]').prop('disabled', false);
        }
      });
      return false;
    });
  });
</script>

<div class="modal fade" id="user-import-modal" aria-hidden="true" style="display: none;">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <form action="../actions/student-registration.php" method="post" enctype="multipart/form-data">
        <div class="modal-header">
          <h5 class="modal-title">Import Students from CSV</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="form-group">
            <label for="csv_file">Select CSV File</label>
            <input type="file" name="csv" id="csv_file" class="form-control-file" accept=".csv" required>
          </div>
          <a href="../assets/csv/sample-student-import.csv" download>Download Sample CSV</a>
        </div>
        <div class="modal-footer justify-content-between">
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary">Import</button>
        </div>
      </form>
    </div>
  </div>
</div>