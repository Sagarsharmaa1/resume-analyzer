<?php
session_start();

// Retrieve data from session
$analysis = $_SESSION['analysis'] ?? '';
$atsScore = $_SESSION['atsScore'] ?? 0;
$scoreBreakdown = $_SESSION['scoreBreakdown'] ?? [];
$strengths = $_SESSION['strengths'] ?? [];
$weaknesses = $_SESSION['weaknesses'] ?? [];
$skills = $_SESSION['skills'] ?? [];
$courses = $_SESSION['courses'] ?? [];
$jobTitle = $_SESSION['jobTitle'] ?? 'Professional';

// Clear the session data
unset(
  $_SESSION['analysis'],
  $_SESSION['atsScore'], 
  $_SESSION['scoreBreakdown'],
  $_SESSION['strengths'],
  $_SESSION['weaknesses'],
  $_SESSION['skills'],
  $_SESSION['courses'],
  $_SESSION['jobTitle']
);

// Function to format the analysis text with better styling
function formatAnalysis($text) {
    // Convert markdown-like formatting to HTML
    $text = preg_replace('/\*\*(.*?)\*\*/', '<strong>$1</strong>', $text);
    $text = preg_replace('/\*(.*?)\*/', '<em>$1</em>', $text);
    
    // Convert numbered lists
    $text = preg_replace('/(\d+)\.\s/', '<br><span class="list-number">$1.</span> ', $text);
    
    // Convert bullet points
    $text = preg_replace('/[-•]\s/', '<br><span class="list-bullet">•</span> ', $text);
    
    // Convert section headers
    $text = preg_replace('/(Strengths|Weaknesses|Skills|Suggested courses|ATS Score|ATS Score breakdown):/i', '<br><strong>$1:</strong>', $text);
    
    return nl2br($text);
}

$formattedAnalysis = formatAnalysis($analysis);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Resume Analysis Results</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <div class="header">
      <h1><i class="fas fa-file-alt"></i> Resume Analysis Results</h1>
      <p>Your resume has been analyzed using AI technology. Here's your ATS score and detailed feedback.</p>
      <?php if (!empty($jobTitle)): ?>
      <div class="job-title-badge">
        <i class="fas fa-briefcase"></i> Suggested Role: <?php echo $jobTitle; ?>
      </div>
      <?php endif; ?>
    </div>

    <div class="dashboard">
      <div class="score-panel">
        <h2 class="score-title"><i class="fas fa-chart-line"></i> ATS Score</h2>
        
        <div class="score-circle">
          <svg class="progress-ring" width="200" height="200">
            <circle class="progress-ring__circle" stroke-width="12" fill="transparent" r="90" cx="100" cy="100"/>
          </svg>
          <div class="score-value"><?php echo $atsScore; ?>%</div>
        </div>
        
        <div class="score-label">
          <?php
          if ($atsScore >= 80) {
              echo "Excellent match for most applications";
          } elseif ($atsScore >= 60) {
              echo "Good match for many applications";
          } else {
              echo "Needs improvement for better matching";
          }
          ?>
        </div>
        
        <div class="stats-grid">
          <div class="stat-card">
            <div class="stat-value"><?php echo count($strengths); ?></div>
            <div class="stat-label">Key Strengths</div>
          </div>
          <div class="stat-card">
            <div class="stat-value"><?php echo count($courses); ?></div>
            <div class="stat-label">Recommended Courses</div>
          </div>
        </div>
        
        <?php if (!empty($scoreBreakdown)): ?>
        <div class="score-breakdown">
          <h3 class="breakdown-title"><i class="fas fa-tachometer-alt"></i> Score Breakdown</h3>
          
          <?php foreach ($scoreBreakdown as $factor => $value): 
            $percent = is_numeric($value) ? $value : rtrim($value, '%');
            $color = '#3a8bbb'; // Default blue
            if ($percent < 70) $color = '#e74c3c'; // Red for low scores
            if ($percent > 85) $color = '#2ecc71'; // Green for high scores
          ?>
          <div class="breakdown-item">
            <div class="breakdown-header">
              <span class="breakdown-name"><?php echo ucfirst(str_replace('_', ' ', $factor)); ?></span>
              <span class="breakdown-percent"><?php echo $value; ?></span>
            </div>
            <div class="breakdown-bar">
              <div class="breakdown-progress" style="width: <?php echo $percent; ?>%; background-color: <?php echo $color; ?>;"></div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>
      </div>

      <div class="analysis-panel">
        <div class="analysis-tabs">
          <div class="tab active" data-tab="overview">Overview</div>
          <div class="tab" data-tab="strengths">Strengths</div>
          <div class="tab" data-tab="weaknesses">Areas to Improve</div>
          <div class="tab" data-tab="skills">Skills Analysis</div>
          <div class="tab" data-tab="courses">Recommended Courses</div>
          <div class="tab" data-tab="comparison">Industry Comparison</div>
        </div>
        
        <div class="tab-content active" id="overview">
          <div class="analysis-section">
            <h3 class="section-title"><i class="fas fa-file-alt"></i> Analysis Overview</h3>
            <div class="analysis-content"><?php echo $formattedAnalysis; ?></div>
          </div>
          
          <?php if (!empty($skills)): ?>
          <div class="analysis-section">
            <h3 class="section-title"><i class="fas fa-lightbulb"></i> Top Skills</h3>
            <div class="skill-tags">
              <?php 
              $allSkills = [];
              foreach ($skills as $category => $skillList) {
                  $allSkills = array_merge($allSkills, $skillList);
              }
              $topSkills = array_slice($allSkills, 0, 10);
              foreach ($topSkills as $skill): ?>
              <span class="skill-tag"><?php echo $skill; ?></span>
              <?php endforeach; ?>
            </div>
          </div>
          <?php endif; ?>
        </div>
        
        <div class="tab-content" id="strengths">
          <div class="analysis-section">
            <h3 class="section-title"><i class="fas fa-star"></i> Key Strengths</h3>
            
            <?php if (!empty($strengths)): ?>
              <?php foreach ($strengths as $strength): ?>
              <div class="strength-item">
                <div class="icon-wrapper strength-icon">
                  <i class="fas fa-check"></i>
                </div>
                <div><?php echo $strength; ?></div>
              </div>
              <?php endforeach; ?>
            <?php else: ?>
              <p>No specific strengths identified. Please check the overview for general analysis.</p>
            <?php endif; ?>
          </div>
        </div>
        
        <div class="tab-content" id="weaknesses">
          <div class="analysis-section">
            <h3 class="section-title"><i class="fas fa-tools"></i> Areas for Improvement</h3>
            
            <?php if (!empty($weaknesses)): ?>
              <?php foreach ($weaknesses as $weakness): ?>
              <div class="weakness-item">
                <div class="icon-wrapper weakness-icon">
                  <i class="fas fa-exclamation"></i>
                </div>
                <div><?php echo $weakness; ?></div>
              </div>
              <?php endforeach; ?>
            <?php else: ?>
              <p>No specific weaknesses identified. Please check the overview for general analysis.</p>
            <?php endif; ?>
          </div>
        </div>
        
        <div class="tab-content" id="skills">
          <div class="analysis-section">
            <h3 class="section-title"><i class="fas fa-lightbulb"></i> Skills Analysis</h3>
            
            <?php if (!empty($skills)): ?>
              <?php foreach ($skills as $category => $skillList): ?>
              <div class="skill-item">
                <div class="icon-wrapper skill-icon">
                  <i class="fas fa-code"></i>
                </div>
                <div>
                  <strong><?php echo ucfirst($category); ?> Skills:</strong>
                  <div class="skill-tags">
                    <?php foreach ($skillList as $skill): ?>
                    <span class="skill-tag"><?php echo $skill; ?></span>
                    <?php endforeach; ?>
                  </div>
                </div>
              </div>
              <?php endforeach; ?>
            <?php else: ?>
              <p>No specific skills analysis available. Please check the overview for general analysis.</p>
            <?php endif; ?>
          </div>
        </div>
        
        <div class="tab-content" id="courses">
          <div class="analysis-section">
            <h3 class="section-title"><i class="fas fa-book-open"></i> Recommended Learning Path</h3>
            
            <?php if (!empty($courses)): ?>
              <?php foreach ($courses as $course): 
                $priorityClass = 'badge-medium';
                if (isset($course['priority'])) {
                  if ($course['priority'] == 'high') $priorityClass = 'badge-high';
                  if ($course['priority'] == 'low') $priorityClass = 'badge-low';
                }
              ?>
              <div class="course-card">
                <div class="course-icon">
                  <i class="fas fa-graduation-cap"></i>
                </div>
                <div class="course-info">
                  <div class="course-title"><?php echo $course['title'] ?? 'Unknown Course'; ?></div>
                  <div class="course-desc"><?php echo $course['description'] ?? 'No description available'; ?></div>
                  <?php if (isset($course['platform'])): ?>
                  <div class="course-platform">Platform: <?php echo $course['platform']; ?></div>
                  <?php endif; ?>
                  <?php if (isset($course['priority'])): ?>
                  <span class="recommendation-badge <?php echo $priorityClass; ?>">
                    <?php echo ucfirst($course['priority']); ?> Priority
                  </span>
                  <?php endif; ?>
                </div>
              </div>
              <?php endforeach; ?>
            <?php else: ?>
              <p>No specific course recommendations available. Please check the overview for general suggestions.</p>
            <?php endif; ?>
          </div>
        </div>
        
        <div class="tab-content" id="comparison">
          <div class="analysis-section">
            <h3 class="section-title"><i class="fas fa-chart-bar"></i> Industry Comparison</h3>
            
            <div class="comparison-chart">
              <div class="chart-bar">
                <div class="chart-fill" style="width: <?php echo $atsScore; ?>%;"></div>
                <span class="chart-label">Your Resume</span>
                <span class="chart-value"><?php echo $atsScore; ?>%</span>
              </div>
              
              <div class="chart-bar">
                <div class="chart-fill" style="width: 85%; background: #9b59b6;"></div>
                <span class="chart-label">Industry Average</span>
                <span class="chart-value">85%</span>
              </div>
              
              <div class="chart-bar">
                <div class="chart-fill" style="width: 92%; background: #2ecc71;"></div>
                <span class="chart-label">Top Candidates</span>
                <span class="chart-value">92%</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="action-buttons">
      <a href="javascript:window.print()" class="btn btn-primary"><i class="fas fa-print"></i> Print Report</a>
      <a href="index.php" class="btn btn-outline"><i class="fas fa-redo"></i> Analyze Another Resume</a>
      <a href="#" class="btn btn-secondary" id="shareBtn"><i class="fas fa-share-alt"></i> Share Results</a>
    </div>

    <p class="print-only">Generated by AI Resume Analyzer - <?php echo date('Y-m-d'); ?></p>
  </div>

  <script src="script.js"></script>
  <script>
    // Pass PHP data to JavaScript
    const atsScore = <?php echo $atsScore; ?>;
    const scoreBreakdown = <?php echo json_encode($scoreBreakdown); ?>;
  </script>
</body>
</html>