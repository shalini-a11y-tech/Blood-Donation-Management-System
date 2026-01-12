<!-- Sidebar Heading -->
<div id="sidebar" style="padding:20px;">
  <h4 style="color:#b71c1c;">Blood Bank Admin</h4>
</div>

<?php
// Sidebar navigation for Admin Panel (cleaned)
?>
<div class="sidebar">
  <b>
    <!-- ✅ Only keep the links you want -->
    <a href="update_page_details.php" <?php if(isset($active) && $active=='updatepage') echo "class='act'"; ?>>
      <span class="glyphicon glyphicon-edit"></span>&nbsp;&nbsp;Update Page Details
    </a>

    <a href="aboutus.php" <?php if(isset($active) && $active=='aboutus') echo "class='act'"; ?>>
      <span class="glyphicon glyphicon-info-sign"></span>&nbsp;&nbsp;About Us
    </a>

    <a href="donor.php" <?php if(isset($active) && $active=='donor') echo "class='act'"; ?>>
      <span class="glyphicon glyphicon-heart"></span>&nbsp;&nbsp;Why Donate Blood
    </a>

    <a href="needforblood.php" <?php if(isset($active) && $active=='need') echo "class='act'"; ?>>
      <span class="glyphicon glyphicon-tint"></span>&nbsp;&nbsp;The Need For Blood
    </a>
  </b>
</div>
