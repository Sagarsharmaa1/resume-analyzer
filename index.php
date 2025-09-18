<?php
session_start();
$error = $_SESSION['error'] ?? '';
unset($_SESSION['error']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>AI Resume Analyzer with ATS Score</title>
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
  <div class="container">
    <div class="header">
      <h1><i class="fas fa-file-alt"></i> AI Resume Analyzer with ATS Score</h1>
      <p>Upload your resume (PDF) and get an ATS compatibility score along with personalized feedback using Google Gemini AI.</p>
    </div>

    <?php if ($error): ?>
    <div class="error-message">
      <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
    </div>
    <?php endif; ?>

    <div class="upload-card">
      <form action="analyze.php" method="POST" enctype="multipart/form-data" id="resumeForm">
        <div class="file-upload-wrapper">
          <label for="resume-upload" class="file-upload-label">
            <i class="fas fa-cloud-upload-alt"></i>
            <span>Choose Resume PDF</span>
          </label>
          <input type="file" id="resume-upload" name="resume" accept=".pdf" required>
          <div id="file-name" class="file-name">No file chosen</div>
        </div>

        <div class="job-desc-wrapper">
          <label for="job-desc"><i class="fas fa-briefcase"></i> Job Description (optional):</label>
          <textarea id="job-desc" name="job_description" rows="6" placeholder="Paste job description here for a more accurate ATS score..."></textarea>
        </div>

        <div class="job-title-wrapper">
          <label for="job-title"><i class="fas fa-user-tie"></i> Desired Job Title (optional):</label>
          <input type="text" id="job-title" name="job_title" placeholder="e.g. Frontend Developer">
        </div>

        <button type="submit" id="analyzeBtn">
          <i class="fas fa-chart-line"></i> Analyze Resume & Get ATS Score
        </button>
      </form>
    </div>

    <div id="loading" class="loading hidden">
      <div class="spinner"></div>
      <p>Analyzing your resume and calculating ATS score... please wait</p>
    </div>
  </div>

  <script src="script.js"></script>
</body>
</html>