<?php
session_start();

// === CONFIG ===
$GEMINI_API_KEY = "AIzaSyCaT94Bqz-AYdrbQo816b9GXdCDEVeakQU";
$uploadDir = __DIR__ . "/uploads/";

// === Ensure uploads folder exists ===
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

// === Handle file upload ===
if (isset($_FILES["resume"]) && $_FILES["resume"]["error"] === 0) {
    $resumeFileName = basename($_FILES["resume"]["name"]);
    $resumePath = $uploadDir . $resumeFileName;
    move_uploaded_file($_FILES["resume"]["tmp_name"], $resumePath);

    // Extract job title from filename or form data if available
    $jobTitle = $_POST["job_title"] ?? pathinfo($resumeFileName, PATHINFO_FILENAME);
    
    // ---- Extract text from PDF (basic only, no OCR) ----
    $text = "";
    try {
        require_once __DIR__ . "/vendor/autoload.php";
        $parser = new \Smalot\PdfParser\Parser();
        $pdf    = $parser->parseFile($resumePath);
        $text   = $pdf->getText();
        
        // Limit text length to avoid API issues
        $text = substr($text, 0, 10000);
    } catch (Exception $e) {
        $text = "Error extracting text: " . $e->getMessage();
    }

    $jobDesc = $_POST["job_description"] ?? "";

    // === Gemini API call ===
    $prompt = "
You are an experienced HR with technical knowledge. 
Review this resume and evaluate:
- 3-4 key strengths (format as bullet points)
- 3-4 weaknesses or areas for improvement (format as bullet points)
- Skills the candidate already has (categorize as Technical, Soft, etc.)
- 3-4 suggested courses with brief descriptions and priority levels
- ATS Score (as a percentage from 0-100) based on how well the resume matches the job description
- ATS Score breakdown with 4-5 factors (keyword_matching, experience_relevance, skills_alignment, formatting, etc.)

Also suggest a job title that would be a good fit for this candidate.

Format your response as JSON with the following structure:
{
  \"analysis\": \"Brief overall analysis\",
  \"ats_score\": 85,
  \"score_breakdown\": {
    \"keyword_matching\": \"85%\",
    \"experience_relevance\": \"90%\",
    \"skills_alignment\": \"80%\",
    \"formatting\": \"75%\"
  },
  \"strengths\": [\"Strength 1\", \"Strength 2\", \"Strength 3\"],
  \"weaknesses\": [\"Weakness 1\", \"Weakness 2\", \"Weakness 3\"],
  \"skills\": {
    \"technical\": [\"JavaScript\", \"React\", \"Node.js\"],
    \"soft\": [\"Communication\", \"Teamwork\"]
  },
  \"courses\": [
    {
      \"title\": \"Course Title\",
      \"description\": \"Course description\",
      \"priority\": \"high\",
      \"platform\": \"Coursera\"
    }
  ],
  \"suggested_job_title\": \"Full Stack Developer\"
}

Resume:
$text

Job Description (if any):
$jobDesc
";

    $ch = curl_init("https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key=$GEMINI_API_KEY");

    $payload = json_encode([
        "contents" => [
            [
                "parts" => [
                    ["text" => $prompt]
                ]
            ]
        ]
    ]);

    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    $response = curl_exec($ch);
    curl_close($ch);

    $result = json_decode($response, true);
    $rawAnalysis = $result["candidates"][0]["content"]["parts"][0]["text"] ?? "No analysis received.";
    
    // Try to parse JSON response
    $jsonStart = strpos($rawAnalysis, '{');
    $jsonEnd = strrpos($rawAnalysis, '}');
    
    if ($jsonStart !== false && $jsonEnd !== false) {
        $jsonStr = substr($rawAnalysis, $jsonStart, $jsonEnd - $jsonStart + 1);
        $parsedAnalysis = json_decode($jsonStr, true);
        
        if (json_last_error() === JSON_ERROR_NONE) {
            $_SESSION['analysis'] = $parsedAnalysis['analysis'] ?? $rawAnalysis;
            $_SESSION['atsScore'] = $parsedAnalysis['ats_score'] ?? 0;
            $_SESSION['scoreBreakdown'] = $parsedAnalysis['score_breakdown'] ?? [];
            $_SESSION['strengths'] = $parsedAnalysis['strengths'] ?? [];
            $_SESSION['weaknesses'] = $parsedAnalysis['weaknesses'] ?? [];
            $_SESSION['skills'] = $parsedAnalysis['skills'] ?? [];
            $_SESSION['courses'] = $parsedAnalysis['courses'] ?? [];
            $_SESSION['jobTitle'] = $parsedAnalysis['suggested_job_title'] ?? $jobTitle;
        } else {
            // Fallback: Clean up the analysis text if it's not JSON
            $_SESSION['analysis'] = preg_replace('/^\*\s*/', '', $rawAnalysis);
            $_SESSION['analysis'] = preg_replace('/\*\s*$/', '', $_SESSION['analysis']);
            $_SESSION['atsScore'] = 0;
            $_SESSION['scoreBreakdown'] = [];
            $_SESSION['strengths'] = [];
            $_SESSION['weaknesses'] = [];
            $_SESSION['skills'] = [];
            $_SESSION['courses'] = [];
            $_SESSION['jobTitle'] = $jobTitle;
        }
    } else {
        // Clean up the analysis text
        $_SESSION['analysis'] = preg_replace('/^\*\s*/', '', $rawAnalysis);
        $_SESSION['analysis'] = preg_replace('/\*\s*$/', '', $_SESSION['analysis']);
        $_SESSION['atsScore'] = 0;
        $_SESSION['scoreBreakdown'] = [];
        $_SESSION['strengths'] = [];
        $_SESSION['weaknesses'] = [];
        $_SESSION['skills'] = [];
        $_SESSION['courses'] = [];
        $_SESSION['jobTitle'] = $jobTitle;
    }
    
    // Redirect to results page
    header('Location: results.php');
    exit();
} else {
    // Handle error - redirect back to form with error message
    $_SESSION['error'] = "Please upload a valid PDF file.";
    header('Location: index.php');
    exit();
}