<?php 
session_start();
include('header.php'); 
?>
  <section class="bg-light vh-100 d-flex">
    <div class="col-3 m-auto">
      <div class="card card-login" style="display:none;">
        <div class="card-body">
          <?php if(isset($_SESSION['error_msg']) && !empty($_SESSION['error_msg'])): ?>
            <div class="alert alert-danger">
              <?php echo $_SESSION['error_msg']; unset($_SESSION['error_msg']); ?>
            </div>
          <?php endif; ?>
          <div class="border rounded-circle mx-auto d-flex " style="width:100px;height:100px" ><i class="fa fa-user text-light fa-3x m-auto"></i></div>
          <form action="actions/login.php" method="POST">
            <!-- Material input -->
                <div class="md-form">
                  <input type="email" id="email" name="email" class="form-control" required>
                  <label for="email">Your Email</label>
                </div>
                <!-- Material input -->
                <div class="md-form">
                  <input type="password" id="password" name="password" class="form-control" required>
                  <label for="password">Your Password</label>
                </div>
            <div class="text-center">
              <button class="btn btn-secondary" name="login">Login</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </section>
  <script>
    $(document).ready(function(){
      // Add a fade-in animation to the login card
      $('.card-login').fadeIn(1000);
    });
  </script>
<?php include('footer.php') ?>
