<!-- 
<!DOCTYPE html>
<html>
<head>
  <title>Employee CRUD</title>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
  <h1>Employee CRUD</h1>
  <h2>Insert Employee</h2>
  <form id="empForm">
    <input type="text" name="name" placeholder="Name" required><br><br>
    <input type="text" name="mobile" placeholder="Mobile" required><br><br>
    <input type="text" name="dept" placeholder="Department"><br><br>
    <input type="text" name="address" placeholder="Address"><br><br>
    <input type="text" name="alternate_mobile" placeholder="Alternate Mobile"><br><br>
    <input type="email" name="email_id" placeholder="Email ID"><br><br>
    <input type="text" name="status" placeholder="Status"><br><br>
    <input type="date" name="created_date"><br><br>
    <button type="submit">Insert</button>
  </form>
  <h2>Update Employee</h2>
  <form id="updateForm" style="display:none;">
    <input type="hidden" name="id" id="up_id">
    <input type="text" name="name" id="up_name" placeholder="Name" required><br><br>
    <input type="text" name="mobile" id="up_mobile" placeholder="Mobile" required><br><br>
    <input type="text" name="dept" id="up_dept" placeholder="Department"><br><br>
    <input type="text" name="address" id="up_address" placeholder="Address"><br><br>
    <input type="text" name="alternate_mobile" id="up_alternate_mobile" placeholder="Alternate Mobile"><br><br>
    <input type="email" name="email_id" id="up_email_id" placeholder="Email ID"><br><br>
    <input type="text" name="status" id="up_status" placeholder="Status"><br><br>
    <input type="date" name="created_date" id="up_created_date"><br><br>
    <button type="submit">Update</button>
  </form>

  <br>
  <button id="viewBtn">View All Employees</button>
  <button id="deleteBtn">Delete Employee by ID</button>
  <button id="deleteSelectedBtn">Delete Selected Employees</button>

  <p id="msg"></p>
  <div id="employeeData"></div>

  <script>
    // insert
    $("#empForm").on("submit", function(e) {
      e.preventDefault();
      $.post("switch.php", $(this).serialize() + "&action=insert", function(response) {
        $("#msg").html(response);
        $("#empForm")[0].reset();
      }).fail(function(xhr) {
        $("#msg").html("❌ AJAX error: " + xhr.statusText);
      });
    });

    // fetch
    $("#viewBtn").on("click", function() {
      $.post("switch.php", { action: "fetch" }, function(data) {
        $("#employeeData").html(data);
      });
    });

    // delete by ID
    $("#deleteBtn").on("click", function () {
      let id = prompt("Enter the ID of the employee to delete:");

      if (id !== null && id.trim() !== "") {
        if (!/^\d+$/.test(id)) {
          alert("❌ Invalid ID. Please enter a numeric ID.");
          return;
        }

        $.post("switch.php", { action: "delete", id: id }, function (response) {
          $("#msg").html(response);
        }).fail(function (xhr) {
          $("#msg").html("❌ AJAX error: " + xhr.statusText);
        });
      }
    });

    // delete selected
    $("#deleteSelectedBtn").on("click", function () {
      let selectedIds = [];

      $(".empCheckbox:checked").each(function () {
        selectedIds.push($(this).val());
      });

      if (selectedIds.length === 0) {
        alert("Please select at least one employee.");
        return;
      }

      if (!confirm("Are you sure you want to delete selected employees?")) return;

      $.post("switch.php", { action: "delete_multiple", ids: selectedIds }, function (response) {
        $("#msg").html(response);
        $("#viewBtn").click(); // refresh
      }).fail(function (xhr) {
        $("#msg").html("❌ AJAX error: " + xhr.statusText);
      });
    });

    // select all checkboxes
    $(document).on('change', '#selectAll', function () {
      $(".empCheckbox").prop('checked', this.checked);
    });

    // handle "Edit" button click
  $(document).on("click", ".editBtn", function () {
    const emp = $(this).data("emp");

    $("#up_id").val(emp.id);
    $("#up_name").val(emp.name);
    $("#up_mobile").val(emp.mobile);
    $("#up_dept").val(emp.dept);
    $("#up_address").val(emp.address);
    $("#up_alternate_mobile").val(emp.alternate_mobile);
    $("#up_email_id").val(emp.email_id);
    $("#up_status").val(emp.status);
    $("#up_created_date").val(emp.created_date);

    $("#updateForm").show();
    window.scrollTo(0, 0); // scroll to top
  });

  // handle update form submit
  $("#updateForm").on("submit", function(e) {
    e.preventDefault();
    $.post("switch.php", $(this).serialize() + "&action=update", function(response) {
      $("#msg").html(response);
      $("#viewBtn").click();
      $("#updateForm")[0].reset();
      $("#updateForm").hide();
    }).fail(function(xhr) {
      $("#msg").html("❌ AJAX error: " + xhr.statusText);
    });
  });

  </script>
</body>
</html> -->

<?php
$host = 'localhost';
$user = 'root';
$password = '';
$dbname = 'vcaretest';
$conn = new mysqli($host, $user, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Employee CRUD</title>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
  <h1>Employee CRUD</h1>

  <h2>Insert Employee</h2>
  <form id="empForm" enctype="multipart/form-data">
    <input type="text" name="name" placeholder="Name" required><br><br>
    <input type="text" name="mobile" placeholder="Mobile" required><br><br>
    <input type="text" name="dept" placeholder="Department"><br><br>
    <input type="text" name="address" placeholder="Address"><br><br>
    <input type="text" name="alternate_mobile" placeholder="Alternate Mobile"><br><br>
    <input type="email" name="email_id" placeholder="Email ID"><br><br>
    <input type="text" name="status" placeholder="Status"><br><br>
    <input type="date" name="created_date"><br><br>
    <input type="file" name="photo" accept="image/*"><br><br>
    <button type="submit">Insert</button>
  </form>

  <h2>Update Employee</h2>
  <form id="updateForm" enctype="multipart/form-data" style="display:none;">
    <input type="hidden" name="id" id="up_id">
    <input type="text" name="name" id="up_name" placeholder="Name" required><br><br>
    <input type="text" name="mobile" id="up_mobile" placeholder="Mobile" required><br><br>
    <input type="text" name="dept" id="up_dept" placeholder="Department"><br><br>
    <input type="text" name="address" id="up_address" placeholder="Address"><br><br>
    <input type="text" name="alternate_mobile" id="up_alternate_mobile" placeholder="Alternate Mobile"><br><br>
    <input type="email" name="email_id" id="up_email_id" placeholder="Email ID"><br><br>
    <input type="text" name="status" id="up_status" placeholder="Status"><br><br>
    <input type="date" name="created_date" id="up_created_date"><br><br>
    <input type="file" name="photo" accept="image/*"><br><br>
    <button type="submit">Update</button>
  </form>

  <br>
  <button id="viewBtn">View All Employees</button>
  <button id="deleteBtn">Delete Employee by ID</button>
  <button id="deleteSelectedBtn">Delete Selected Employees</button>

  <p id="msg"></p>
  <div id="employeeData"></div>

  <script>
    // insert
    $("#empForm").on("submit", function(e) {
      e.preventDefault();
      let formData = new FormData(this);
      formData.append("action", "insert");

      $.ajax({
        url: "switch.php",
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,
        success: function(response) {
          $("#msg").html(response);
          $("#empForm")[0].reset();
        },
        error: function(xhr) {
          $("#msg").html("❌ AJAX error: " + xhr.statusText);
        }
      });
    });

    // fetch
    $("#viewBtn").on("click", function() {
      $.post("switch.php", { action: "fetch" }, function(data) {
        $("#employeeData").html(data);
      });
    });

    // delete by ID
    $("#deleteBtn").on("click", function () {
      let id = prompt("Enter the ID of the employee to delete:");
      if (id && /^\d+$/.test(id)) {
        $.post("switch.php", { action: "delete", id: id }, function (response) {
          $("#msg").html(response);
          $("#viewBtn").click();
        });
      }
    });

    // delete selected
    $("#deleteSelectedBtn").on("click", function () {
      let selectedIds = [];
      $(".empCheckbox:checked").each(function () {
        selectedIds.push($(this).val());
      });

      if (selectedIds.length === 0) return alert("Select at least one employee.");
      if (!confirm("Delete selected employees?")) return;

      $.post("switch.php", { action: "delete_multiple", ids: selectedIds }, function (response) {
        $("#msg").html(response);
        $("#viewBtn").click();
      });
    });

    // select all
    $(document).on('change', '#selectAll', function () {
      $(".empCheckbox").prop('checked', this.checked);
    });

    // edit button click
    $(document).on("click", ".editBtn", function () {
      const emp = $(this).data("emp");

      $("#up_id").val(emp.id);
      $("#up_name").val(emp.name);
      $("#up_mobile").val(emp.mobile);
      $("#up_dept").val(emp.dept);
      $("#up_address").val(emp.address);
      $("#up_alternate_mobile").val(emp.alternate_mobile);
      $("#up_email_id").val(emp.email_id);
      $("#up_status").val(emp.status);
      $("#up_created_date").val(emp.created_date);
      $("#updateForm").show();
      window.scrollTo(0, 0);
    });

    // update
    $("#updateForm").on("submit", function(e) {
      e.preventDefault();
      let formData = new FormData(this);
      formData.append("action", "update");

      $.ajax({
        url: "switch.php",
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,
        success: function(response) {
          $("#msg").html(response);
          $("#updateForm")[0].reset();
          $("#updateForm").hide();
          $("#viewBtn").click();
        },
        error: function(xhr) {
          $("#msg").html("❌ AJAX error: " + xhr.statusText);
        }
      });
    });
  </script>
</body>
</html>
