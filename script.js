document.addEventListener('DOMContentLoaded', function() {
  // Tab functionality
  const tabs = document.querySelectorAll('.tab');
  tabs.forEach(tab => {
    tab.addEventListener('click', () => {
      // Remove active class from all tabs
      tabs.forEach(t => t.classList.remove('active'));
      // Add active class to clicked tab
      tab.classList.add('active');
      
      // Hide all tab content
      document.querySelectorAll('.tab-content').forEach(content => {
        content.classList.remove('active');
      });
      
      // Show the selected tab content
      const tabId = tab.getAttribute('data-tab');
      document.getElementById(tabId).classList.add('active');
    });
  });
  
  // Animate progress bars and circle
  setTimeout(() => {
    // Animate score circle
    const score = typeof atsScore !== 'undefined' ? atsScore : 78;
    const circle = document.querySelector('.progress-ring__circle');
    if (circle) {
      const radius = circle.r.baseVal.value;
      const circumference = 2 * Math.PI * radius;
      
      circle.style.strokeDasharray = `${circumference} ${circumference}`;
      circle.style.strokeDashoffset = `${circumference}`;
      
      const offset = circumference - (score / 100) * circumference;
      
      // Set color based on score
      if (score >= 80) {
        circle.style.stroke = '#2ecc71';
      } else if (score >= 60) {
        circle.style.stroke = '#3498db';
      } else {
        circle.style.stroke = '#e74c3c';
      }
      
      circle.style.transition = 'stroke-dashoffset 1.5s ease-in-out';
      circle.style.strokeDashoffset = offset;
    }
    
    // Animate progress bars
    document.querySelectorAll('.breakdown-progress').forEach(progress => {
      const width = progress.style.width;
      progress.style.width = '0';
      setTimeout(() => {
        progress.style.transition = 'width 1.5s ease-in-out';
        progress.style.width = width;
      }, 300);
    });
    
    // Animate comparison chart
    document.querySelectorAll('.chart-fill').forEach(bar => {
      const width = bar.style.width;
      bar.style.width = '0';
      setTimeout(() => {
        bar.style.transition = 'width 1.5s ease-in-out';
        bar.style.width = width;
      }, 500);
    });
  }, 100);
  
  // Share functionality
  const shareBtn = document.getElementById('shareBtn');
  if (shareBtn) {
    shareBtn.addEventListener('click', function(e) {
      e.preventDefault();
      if (navigator.share) {
        navigator.share({
          title: 'My Resume Analysis Results',
          text: `Check out my resume analysis results with an ATS score of ${typeof atsScore !== 'undefined' ? atsScore : '78'}%`,
          url: window.location.href
        })
        .catch(error => {
          console.log('Sharing failed', error);
          alert('Sharing is not supported on your browser. You can copy the URL to share.');
        });
      } else {
        alert('Web Share API not supported in your browser. You can copy the URL to share.');
      }
    });
  }
  
  // Add animation to cards on scroll
  const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
  };
  
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.style.opacity = 1;
        entry.target.style.transform = 'translateY(0)';
      }
    });
  }, observerOptions);
  
  document.querySelectorAll('.strength-item, .weakness-item, .skill-item, .course-card').forEach(item => {
    item.style.opacity = 0;
    item.style.transform = 'translateY(20px)';
    item.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
    observer.observe(item);
  });
  
  // Print functionality
  const printBtn = document.querySelector('[href="javascript:window.print()"]');
  if (printBtn) {
    printBtn.addEventListener('click', function(e) {
      e.preventDefault();
      window.print();
    });
  }
});