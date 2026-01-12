<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Donate Blood - Blood Donation Dashboard</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background: linear-gradient(to right, #f8f9fa, #ffe5e5);
    }
    header, footer {
      background: linear-gradient(90deg, #c62828, #b71c1c);
      color: #fff;
      text-align: center;
      padding: 15px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    }
    h1 {
      font-weight: 700;
      color: #c62828;
    }
    .container {
      width: 90%;
      max-width: 1100px;
      margin: 50px auto;
    }
    .card {
      background: #fff;
      border-radius: 15px;
      box-shadow: 0 6px 20px rgba(0,0,0,0.15);
      padding: 25px;
      transition: transform 0.3s ease;
    }
    .card:hover {
      transform: scale(1.02);
    }
    label {
      font-weight: 600;
      display: block;
      margin-bottom: 5px;
      color: #b71c1c;
    }
    input, select, textarea {
      width: 100%;
      padding: 10px;
      border-radius: 8px;
      border: 1px solid #ccc;
      margin-bottom: 15px;
      font-size: 14px;
    }
    .btn-gradient {
      background: linear-gradient(45deg, #c62828, #e53935);
      color: #fff;
      font-weight: bold;
      border-radius: 30px;
      padding: 12px 35px;
      border: none;
      cursor: pointer;
      transition: 0.3s;
      box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    }
    .btn-gradient:hover {
      background: linear-gradient(45deg, #b71c1c, #c62828);
      transform: scale(1.05);
    }
    .row {
      display: flex;
      flex-wrap: wrap;
      gap: 20px;
    }
    .col-4 {
      flex: 1 1 calc(33.333% - 20px);
      min-width: 250px;
    }
    .col-12 {
      flex: 1 1 100%;
    }
    .text-center {
      text-align: center;
    }
    .lead {
      color: #555;
      font-size: 16px;
    }
    /* Back to Home button */
    .btn-home {
      background: linear-gradient(45deg, #c62828, #b71c1c);
      color: #fff;
      font-weight: bold;
      border-radius: 30px;
      padding: 12px 25px;
      transition: 0.3s;
      position: fixed;
      bottom: 20px;
      right: 20px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.2);
      text-decoration: none;
    }
    .btn-home:hover {
      background: linear-gradient(45deg, #b71c1c, #c62828);
      transform: scale(1.05);
      color: #fff;
    }
  </style>
</head>
<body>
  <header>
    <h2>Blood Donation Dashboard</h2>
  </header>

  <div class="container">
    <div class="text-center">
      <h1>🩸 Donate Blood</h1>
      <p class="lead">Your donation can save lives. Fill out the form below to become a donor.</p>
    </div>

    <div class="card">
      <form id="donorForm">
        <div class="row">
          <div class="col-4">
            <label><i class="fas fa-user"></i> Full Name <span style="color:red">*</span></label>
            <input type="text" name="fullname" required>
          </div>
          <div class="col-4">
            <label><i class="fas fa-phone"></i> Mobile Number <span style="color:red">*</span></label>
            <input type="text" name="mobileno" required>
          </div>
          <div class="col-4">
            <label><i class="fas fa-envelope"></i> Email Id</label>
            <input type="email" name="emailid">
          </div>
        </div>

        <div class="row">
          <div class="col-4">
            <label><i class="fas fa-birthday-cake"></i> Age (18–65) <span style="color:red">*</span></label>
            <input type="number" name="age" min="18" max="65" required>
          </div>
          <div class="col-4">
            <label><i class="fas fa-weight"></i> Weight (50–150 kg) <span style="color:red">*</span></label>
            <input type="number" name="weight" min="50" max="150" required>
          </div>
          <div class="col-4">
            <label><i class="fas fa-venus-mars"></i> Gender <span style="color:red">*</span></label>
            <select name="gender" required>
              <option value="">Select</option>
              <option value="Male">Male</option>
              <option value="Female">Female</option>
            </select>
          </div>
        </div>

        <div class="row">
          <div class="col-4">
            <label><i class="fas fa-tint"></i> Blood Group <span style="color:red">*</span></label>
            <select name="blood" required>
              <option value="" disabled selected>Select</option>
              <option value="A+">A+</option>
              <option value="A−">A−</option>
              <option value="B+">B+</option>
              <option value="B−">B−</option>
              <option value="O+">O+</option>
              <option value="O−">O−</option>
              <option value="AB+">AB+</option>
              <option value="AB−">AB−</option>
            </select>
          </div>
          <div class="col-4">
            <label><i class="fas fa-notes-medical"></i> Any Disease? <span style="color:red">*</span></label>
            <select name="disease" required>
              <option value="">Select</option>
              <option value="No">No</option>
              <option value="Yes">Yes</option>
            </select>
          </div>
          <div class="col-4">
            <label><i class="fas fa-home"></i> Address <span style="color:red">*</span></label>
            <textarea name="address" rows="3" required></textarea>
          </div>
        </div>

        <div class="row">
          <div class="col-12 text-center">
            <button type="submit" class="btn-gradient">🚀 Submit</button>
          </div>
        </div>
      </form>
    </div>
  </div>

  <footer>
    <p>&copy; 2025 Blood Donation Dashboard | Designed with ❤️</p>
  </footer>

  <!-- ✅ Back to Home Button -->
  <a href="dashboard.php" class="btn-home">⬅️ Back to Home</a>

  <script>
    document.getElementById("donorForm").addEventListener("submit", function(e){
      e.preventDefault();
      const age = parseInt(this.age.value);
      const weight = parseInt(this.weight.value);
      const disease = this.disease.value;

      if (age < 18 || age > 65) {
        alert("❌ Age must be between 18 and 65 to donate blood.");
        return;
      }
      if (weight < 50 || weight > 150) {
        alert("❌ Weight must be between 50 and 150 kg to donate blood.");
        return;
      }
      if (disease === "Yes") {
        alert("❌ You are not eligible to donate blood due to medical condition.");
        return;
      }

      alert("✅ Form submitted successfully! You are eligible to donate blood.");
    });
  </script>
</body>
</html>
