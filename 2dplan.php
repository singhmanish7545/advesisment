<div class="video-manager">
  <header class="manager-header">
    <h1><i class="fas fa-video"></i> Video Manager</h1>
    <p class="subtitle">Upload, organize, and download your video content</p>
  </header>
  
  <div class="manager-container">
    <!-- Upload Section -->
    <section class="upload-section card slide-in">
      <div class="card-header">
        <i class="fas fa-cloud-upload-alt"></i>
        <h2>Upload Video</h2>
      </div>
      <div class="card-body">
        <form id="uploadForm" class="upload-form">
          <div class="file-drop-area" id="dropArea">
            <div class="drop-content">
              <i class="fas fa-file-video pulse"></i>
              <p class="drop-text">Drag & drop video files here</p>
              <p class="drop-subtext">or click to browse files</p>
              <input type="file" id="videoFile" accept="video/*" class="file-input">
            </div>
          </div>
          
          <div class="quality-selector">
            <h3>Select Quality:</h3>
            <div class="quality-options">
              <label class="quality-option">
                <input type="radio" name="quality" value="normal" checked>
                <div class="option-card">
                  <i class="fas fa-mobile-alt"></i>
                  <span>480p</span>
                  <small>Standard</small>
                </div>
              </label>
              
              <label class="quality-option">
                <input type="radio" name="quality" value="hd">
                <div class="option-card">
                  <i class="fas fa-laptop"></i>
                  <span>1080p</span>
                  <small>HD</small>
                </div>
              </label>
              
              <label class="quality-option">
                <input type="radio" name="quality" value="4k">
                <div class="option-card">
                  <i class="fas fa-tv"></i>
                  <span>2160p</span>
                  <small>4K Ultra</small>
                </div>
              </label>
            </div>
          </div>
          
          <div class="upload-progress" style="display: none;">
            <div class="progress-info">
              <span class="progress-text">Uploading...</span>
              <span class="progress-percent">0%</span>
            </div>
            <div class="progress-bar">
              <div class="progress-fill"></div>
            </div>
          </div>
          
          <button type="submit" class="upload-btn btn-primary">
            <span class="btn-text">Start Upload</span>
            <span class="btn-icon"><i class="fas fa-arrow-up"></i></span>
            <span class="btn-spinner" style="display: none;"><i class="fas fa-spinner fa-spin"></i></span>
          </button>
        </form>
        
        <div id="uploadStatus" class="status-message" style="display:none;"></div>
      </div>
    </section>
    
    <!-- Download Section -->
    <section class="download-section card slide-in" style="animation-delay: 0.1s;">
      <div class="card-header">
        <i class="fas fa-cloud-download-alt"></i>
        <h2>Your Videos</h2>
        <div class="search-box">
          <i class="fas fa-search"></i>
          <input type="text" placeholder="Search videos..." class="search-input">
        </div>
      </div>
      
      <div class="card-body">
        <div class="video-list">
          <!-- Video Item 1 -->
          <div class="video-item">
            <div class="video-thumbnail">
              <img src="https://via.placeholder.com/160x90/4361ee/ffffff?text=Sample" alt="Video thumbnail">
              <div class="play-overlay">
                <i class="fas fa-play"></i>
              </div>
              <div class="duration-badge">4:32</div>
            </div>
            
            <div class="video-details">
              <h3 class="video-title">Sample Video Tutorial</h3>
              <div class="video-meta">
                <span><i class="fas fa-calendar-alt"></i> Aug 5, 2023</span>
                <span><i class="fas fa-file-alt"></i> 45.2 MB</span>
              </div>
              
              <div class="video-actions">
                <div class="status-badge success">
                  <i class="fas fa-check-circle"></i>
                  <span>Ready</span>
                </div>
                
                <div class="dropdown">
                  <button class="download-btn btn-secondary">
                    <i class="fas fa-download"></i>
                    <span>Download</span>
                  </button>
                  <div class="dropdown-menu">
                    <a href="#" data-quality="normal"><i class="fas fa-mobile-alt"></i> Standard Quality</a>
                    <a href="#" data-quality="hd"><i class="fas fa-laptop"></i> HD Quality</a>
                    <a href="#" data-quality="4k"><i class="fas fa-tv"></i> 4K Quality</a>
                  </div>
                </div>
              </div>
            </div>
          </div>
          
          <!-- Video Item 2 -->
          <div class="video-item">
            <div class="video-thumbnail">
              <img src="https://via.placeholder.com/160x90/3a0ca3/ffffff?text=Product" alt="Video thumbnail">
              <div class="play-overlay">
                <i class="fas fa-play"></i>
              </div>
              <div class="duration-badge">12:45</div>
            </div>
            
            <div class="video-details">
              <h3 class="video-title">Product Demo Video</h3>
              <div class="video-meta">
                <span><i class="fas fa-calendar-alt"></i> Aug 3, 2023</span>
                <span><i class="fas fa-file-alt"></i> 128.5 MB</span>
              </div>
              
              <div class="video-actions">
                <div class="status-badge warning">
                  <i class="fas fa-clock"></i>
                  <span>Processing</span>
                </div>
                
                <div class="dropdown">
                  <button class="download-btn btn-secondary" disabled>
                    <i class="fas fa-download"></i>
                    <span>Download</span>
                  </button>
                </div>
              </div>
            </div>
          </div>
          
          <!-- Video Item 3 -->
          <div class="video-item">
            <div class="video-thumbnail">
              <img src="https://via.placeholder.com/160x90/7209b7/ffffff?text=Event" alt="Video thumbnail">
              <div class="play-overlay">
                <i class="fas fa-play"></i>
              </div>
              <div class="duration-badge">8:21</div>
            </div>
            
            <div class="video-details">
              <h3 class="video-title">Company Event Highlights</h3>
              <div class="video-meta">
                <span><i class="fas fa-calendar-alt"></i> Jul 28, 2023</span>
                <span><i class="fas fa-file-alt"></i> 89.7 MB</span>
              </div>
              
              <div class="video-actions">
                <div class="status-badge success">
                  <i class="fas fa-check-circle"></i>
                  <span>Ready</span>
                </div>
                
                <div class="dropdown">
                  <button class="download-btn btn-secondary">
                    <i class="fas fa-download"></i>
                    <span>Download</span>
                  </button>
                  <div class="dropdown-menu">
                    <a href="#" data-quality="normal"><i class="fas fa-mobile-alt"></i> Standard Quality</a>
                    <a href="#" data-quality="hd"><i class="fas fa-laptop"></i> HD Quality</a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>
</div>

<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
@import url('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css');

:root {
  --primary: #4361ee;
  --primary-dark: #3a0ca3;
  --primary-light: #4895ef;
  --secondary: #f72585;
  --success: #4cc9f0;
  --success-dark: #38b6db;
  --warning: #f8961e;
  --danger: #f94144;
  --light: #f8f9fa;
  --dark: #212529;
  --gray: #6c757d;
  --light-gray: #e9ecef;
  --border: #dee2e6;
  --card-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
  --transition: all 0.3s ease;
}

* {
  box-sizing: border-box;
  margin: 0;
  padding: 0;
}

body {
  font-family: 'Poppins', sans-serif;
  line-height: 1.6;
  color: var(--dark);
  background-color: #f5f7ff;
  padding: 20px;
}

.video-manager {
  max-width: 1200px;
  margin: 0 auto;
}

.manager-header {
  text-align: center;
  margin-bottom: 30px;
  animation: fadeIn 0.5s ease;
}

.manager-header h1 {
  color: var(--primary-dark);
  font-size: 2.5rem;
  margin-bottom: 5px;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 15px;
}

.manager-header .subtitle {
  color: var(--gray);
  font-size: 1.1rem;
  font-weight: 300;
}

.manager-container {
  display: grid;
  grid-template-columns: 1fr;
  gap: 30px;
}

.card {
  background: white;
  border-radius: 12px;
  box-shadow: var(--card-shadow);
  overflow: hidden;
  transition: var(--transition);
}

.card:hover {
  transform: translateY(-5px);
  box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
}

.card-header {
  padding: 20px 25px;
  border-bottom: 1px solid var(--light-gray);
  display: flex;
  align-items: center;
  gap: 15px;
  background: linear-gradient(135deg, #f5f7ff 0%, #ffffff 100%);
}

.card-header i {
  font-size: 1.5rem;
  color: var(--primary);
}

.card-header h2 {
  font-size: 1.5rem;
  color: var(--primary-dark);
  font-weight: 600;
}

.card-body {
  padding: 25px;
}

/* Upload Section Styles */
.upload-form {
  display: flex;
  flex-direction: column;
  gap: 25px;
}

.file-drop-area {
  border: 2px dashed var(--border);
  border-radius: 10px;
  padding: 40px 20px;
  text-align: center;
  cursor: pointer;
  transition: var(--transition);
  position: relative;
  overflow: hidden;
  background-color: rgba(67, 97, 238, 0.03);
}

.file-drop-area:hover {
  border-color: var(--primary-light);
  background-color: rgba(67, 97, 238, 0.05);
}

.file-drop-area.highlight {
  border-color: var(--primary);
  background-color: rgba(67, 97, 238, 0.08);
  animation: pulseBorder 2s infinite;
}

.drop-content {
  pointer-events: none;
}

.file-drop-area i {
  font-size: 3rem;
  color: var(--primary-light);
  margin-bottom: 15px;
}

.drop-text {
  font-size: 1.2rem;
  font-weight: 500;
  color: var(--dark);
  margin-bottom: 5px;
}

.drop-subtext {
  font-size: 0.9rem;
  color: var(--gray);
}

.file-input {
  position: absolute;
  left: 0;
  top: 0;
  width: 100%;
  height: 100%;
  opacity: 0;
  cursor: pointer;
}

.quality-selector h3 {
  font-size: 1.1rem;
  margin-bottom: 15px;
  color: var(--dark);
}

.quality-options {
  display: flex;
  gap: 15px;
  flex-wrap: wrap;
}

.quality-option {
  flex: 1;
  min-width: 120px;
}

.quality-option input {
  display: none;
}

.option-card {
  padding: 15px;
  border: 1px solid var(--border);
  border-radius: 8px;
  text-align: center;
  cursor: pointer;
  transition: var(--transition);
  background: white;
}

.quality-option input:checked + .option-card {
  border-color: var(--primary);
  background: rgba(67, 97, 238, 0.05);
  box-shadow: 0 0 0 2px rgba(67, 97, 238, 0.2);
}

.option-card i {
  font-size: 2rem;
  color: var(--primary);
  margin-bottom: 10px;
  display: block;
}

.option-card span {
  display: block;
  font-weight: 500;
  color: var(--dark);
}

.option-card small {
  color: var(--gray);
  font-size: 0.8rem;
}

.upload-progress {
  margin-top: 10px;
}

.progress-info {
  display: flex;
  justify-content: space-between;
  margin-bottom: 8px;
}

.progress-text {
  font-size: 0.9rem;
  color: var(--gray);
}

.progress-percent {
  font-weight: 500;
  color: var(--primary-dark);
}

.progress-bar {
  height: 6px;
  background-color: var(--light-gray);
  border-radius: 3px;
  overflow: hidden;
}

.progress-fill {
  height: 100%;
  background: linear-gradient(90deg, var(--primary-light), var(--primary));
  width: 0%;
  border-radius: 3px;
  transition: width 0.3s ease;
}

.btn-primary {
  background: linear-gradient(135deg, var(--primary), var(--primary-dark));
  color: white;
  border: none;
  padding: 12px 25px;
  border-radius: 8px;
  font-size: 1rem;
  font-weight: 500;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 10px;
  cursor: pointer;
  transition: var(--transition);
  box-shadow: 0 4px 15px rgba(67, 97, 238, 0.3);
}

.btn-primary:hover {
  transform: translateY(-2px);
  box-shadow: 0 6px 20px rgba(67, 97, 238, 0.4);
}

.btn-primary:active {
  transform: translateY(0);
}

.btn-text {
  transition: var(--transition);
}

.btn-icon {
  transition: var(--transition);
}

.btn-spinner {
  display: none;
}

.status-message {
  padding: 12px 15px;
  border-radius: 8px;
  font-size: 0.9rem;
  margin-top: 15px;
  display: flex;
  align-items: center;
  gap: 10px;
  animation: fadeIn 0.3s ease;
}

.status-message.success {
  background-color: rgba(76, 201, 240, 0.1);
  color: var(--success-dark);
  border-left: 4px solid var(--success);
}

.status-message.error {
  background-color: rgba(249, 65, 68, 0.1);
  color: var(--danger);
  border-left: 4px solid var(--danger);
}

/* Download Section Styles */
.search-box {
  position: relative;
  margin-left: auto;
  width: 250px;
}

.search-box i {
  position: absolute;
  left: 15px;
  top: 50%;
  transform: translateY(-50%);
  color: var(--gray);
}

.search-input {
  width: 100%;
  padding: 10px 15px 10px 40px;
  border: 1px solid var(--border);
  border-radius: 8px;
  font-size: 0.9rem;
  transition: var(--transition);
}

.search-input:focus {
  outline: none;
  border-color: var(--primary-light);
  box-shadow: 0 0 0 2px rgba(67, 97, 238, 0.2);
}

.video-list {
  display: flex;
  flex-direction: column;
  gap: 15px;
}

.video-item {
  display: flex;
  gap: 20px;
  padding: 15px;
  border-radius: 10px;
  background: white;
  transition: var(--transition);
  border: 1px solid var(--light-gray);
  animation: fadeIn 0.5s ease;
}

.video-item:hover {
  transform: translateY(-3px);
  box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
}

.video-thumbnail {
  flex-shrink: 0;
  width: 160px;
  height: 90px;
  border-radius: 8px;
  overflow: hidden;
  position: relative;
}

.video-thumbnail img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: var(--transition);
}

.video-item:hover .video-thumbnail img {
  transform: scale(1.05);
}

.play-overlay {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0, 0, 0, 0.3);
  display: flex;
  align-items: center;
  justify-content: center;
  opacity: 0;
  transition: var(--transition);
}

.video-item:hover .play-overlay {
  opacity: 1;
}

.play-overlay i {
  color: white;
  font-size: 1.5rem;
  background: rgba(67, 97, 238, 0.8);
  width: 40px;
  height: 40px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
}

.duration-badge {
  position: absolute;
  bottom: 8px;
  right: 8px;
  background: rgba(0, 0, 0, 0.7);
  color: white;
  padding: 3px 8px;
  border-radius: 4px;
  font-size: 0.7rem;
  font-weight: 500;
}

.video-details {
  flex: 1;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
}

.video-title {
  font-size: 1.1rem;
  font-weight: 500;
  color: var(--dark);
  margin-bottom: 5px;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.video-meta {
  display: flex;
  gap: 15px;
  font-size: 0.85rem;
  color: var(--gray);
  margin-bottom: 10px;
}

.video-meta i {
  margin-right: 5px;
}

.video-actions {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-top: auto;
}

.status-badge {
  display: flex;
  align-items: center;
  gap: 5px;
  font-size: 0.8rem;
  font-weight: 500;
  padding: 5px 10px;
  border-radius: 20px;
}

.status-badge.success {
  background: rgba(76, 201, 240, 0.1);
  color: var(--success-dark);
}

.status-badge.warning {
  background: rgba(248, 150, 30, 0.1);
  color: var(--warning);
}

.btn-secondary {
  background: white;
  color: var(--primary);
  border: 1px solid var(--primary);
  padding: 8px 15px;
  border-radius: 6px;
  font-size: 0.9rem;
  font-weight: 500;
  display: flex;
  align-items: center;
  gap: 8px;
  cursor: pointer;
  transition: var(--transition);
}

.btn-secondary:hover {
  background: rgba(67, 97, 238, 0.05);
  box-shadow: 0 2px 8px rgba(67, 97, 238, 0.1);
}

.btn-secondary:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

.dropdown {
  position: relative;
}

.dropdown-menu {
  position: absolute;
  right: 0;
  bottom: 100%;
  background: white;
  min-width: 200px;
  border-radius: 8px;
  box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
  z-index: 10;
  opacity: 0;
  visibility: hidden;
  transform: translateY(10px);
  transition: var(--transition);
}

.dropdown:hover .dropdown-menu {
  opacity: 1;
  visibility: visible;
  transform: translateY(0);
}

.dropdown-menu a {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 10px 15px;
  color: var(--dark);
  text-decoration: none;
  font-size: 0.9rem;
  transition: var(--transition);
  border-bottom: 1px solid var(--light-gray);
}

.dropdown-menu a:hover {
  background: var(--light);
  color: var(--primary);
}

.dropdown-menu a i {
  width: 20px;
  text-align: center;
}

/* Animations */
@keyframes fadeIn {
  from { opacity: 0; }
  to { opacity: 1; }
}

@keyframes slideIn {
  from { 
    opacity: 0;
    transform: translateY(20px);
  }
  to { 
    opacity: 1;
    transform: translateY(0);
  }
}

@keyframes pulse {
  0% { transform: scale(1); }
  50% { transform: scale(1.05); }
  100% { transform: scale(1); }
}

@keyframes pulseBorder {
  0% { box-shadow: 0 0 0 0 rgba(67, 97, 238, 0.4); }
  70% { box-shadow: 0 0 0 10px rgba(67, 97, 238, 0); }
  100% { box-shadow: 0 0 0 0 rgba(67, 97, 238, 0); }
}

.slide-in {
  animation: slideIn 0.5s ease forwards;
}

.pulse {
  animation: pulse 2s infinite;
}

/* Responsive Design */
@media (max-width: 992px) {
  .manager-container {
    grid-template-columns: 1fr;
  }
}

@media (max-width: 768px) {
  .video-item {
    flex-direction: column;
  }
  
  .video-thumbnail {
    width: 100%;
    height: auto;
    aspect-ratio: 16/9;
  }
  
  .search-box {
    width: 100%;
    margin-top: 15px;
  }
  
  .quality-options {
    flex-direction: column;
  }
}

@media (max-width: 576px) {
  .manager-header h1 {
    font-size: 2rem;
  }
  
  .card-header {
    flex-direction: column;
    align-items: flex-start;
    gap: 10px;
  }
  
  .search-box {
    width: 100%;
  }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
  // File upload drag and drop
  const dropArea = document.getElementById('dropArea');
  const fileInput = document.getElementById('videoFile');
  const MAX_FILE_SIZE = 100 * 1024 * 1024; // 100MB
  
  // Highlight drop area when file is dragged over
  ['dragenter', 'dragover'].forEach(eventName => {
    dropArea.addEventListener(eventName, (e) => {
      e.preventDefault();
      dropArea.classList.add('highlight');
    });
  });
  
  // Remove highlight when file leaves
  ['dragleave', 'drop'].forEach(eventName => {
    dropArea.addEventListener(eventName, (e) => {
      e.preventDefault();
      dropArea.classList.remove('highlight');
    });
  });
  
  // Handle dropped files
  dropArea.addEventListener('drop', (e) => {
    if (e.dataTransfer.files.length) {
      fileInput.files = e.dataTransfer.files;
      validateAndUpdateFile();
    }
  });
  
  // Handle selected files
  fileInput.addEventListener('change', validateAndUpdateFile);
  
  function validateAndUpdateFile() {
    if (fileInput.files && fileInput.files.length > 0) {
      const file = fileInput.files[0];
      
      // Validate file type
      if (!file.type.startsWith('video/')) {
        showStatus('Please select a valid video file', 'error');
        resetFileInput();
        return;
      }
      
      // Validate file size
      if (file.size > MAX_FILE_SIZE) {
        showStatus('File size exceeds 100MB limit', 'error');
        resetFileInput();
        return;
      }
      
      // Update UI with file info
      const fileName = fileInput.files[0].name;
      const fileSize = (fileInput.files[0].size / (1024 * 1024)).toFixed(2);
      const fileType = fileInput.files[0].type.split('/')[1].toUpperCase();
      
      dropArea.querySelector('.drop-content').innerHTML = `
        <i class="fas fa-file-video"></i>
        <p class="drop-text">${fileName}</p>
        <p class="drop-subtext">${fileSize} MB • ${fileType}</p>
      `;
    }
  }
  
  function resetFileInput() {
    fileInput.value = '';
    dropArea.querySelector('.drop-content').innerHTML = `
      <i class="fas fa-file-video pulse"></i>
      <p class="drop-text">Drag & drop video files here</p>
      <p class="drop-subtext">or click to browse files</p>
    `;
  }
  
  // Upload form submission
  const uploadForm = document.getElementById('uploadForm');
  const uploadStatus = document.getElementById('uploadStatus');
  
  uploadForm.addEventListener('submit', async function(e) {
    e.preventDefault();
    
    if (!fileInput.files || fileInput.files.length === 0) {
      showStatus('Please select a video file to upload', 'error');
      return;
    }

    const file = fileInput.files[0];
    const formData = new FormData();
    formData.append('video', file);
    formData.append('quality', document.querySelector('input[name="quality"]:checked').value);

    const uploadBtn = uploadForm.querySelector('.upload-btn');
    const btnText = uploadBtn.querySelector('.btn-text');
    const btnIcon = uploadBtn.querySelector('.btn-icon');
    const spinner = uploadBtn.querySelector('.btn-spinner');
    const progressBar = document.querySelector('.progress-fill');
    const progressPercent = document.querySelector('.progress-percent');
    const uploadProgress = document.querySelector('.upload-progress');

    // Show loading state
    btnText.textContent = 'Uploading...';
    btnIcon.style.display = 'none';
    spinner.style.display = 'block';
    uploadProgress.style.display = 'block';
    uploadBtn.disabled = true;

    try {
      // Simulate upload progress (replace with actual upload code)
      let progress = 0;
      const interval = setInterval(() => {
        progress += Math.random() * 10;
        if (progress > 100) progress = 100;
        
        progressBar.style.width = `${progress}%`;
        progressPercent.textContent = `${Math.round(progress)}%`;
        
        if (progress === 100) {
          clearInterval(interval);
          setTimeout(() => {
            // Show success state
            btnText.textContent = 'Upload Complete!';
            spinner.style.display = 'none';
            btnIcon.innerHTML = '<i class="fas fa-check"></i>';
            btnIcon.style.display = 'block';
            
            // Reset after delay
            setTimeout(() => {
              uploadBtn.disabled = false;
              btnText.textContent = 'Start Upload';
              btnIcon.innerHTML = '<i class="fas fa-arrow-up"></i>';
              uploadProgress.style.display = 'none';
              progressBar.style.width = '0%';
              progressPercent.textContent = '0%';
              
              // Reset file input
              resetFileInput();
              
              // Show success message
              showStatus('Video uploaded successfully! Processing may take a few minutes.', 'success');
            }, 1500);
          }, 500);
        }
      }, 300);
      
      // For actual implementation, replace with:
      /*
      const response = await fetch('your-upload-endpoint', {
        method: 'POST',
        body: formData
      });
      
      if (!response.ok) throw new Error('Upload failed');
      const result = await response.json();
      showStatus('Upload successful!', 'success');
      */
      
    } catch (error) {
      showStatus('Upload failed. Please try again.', 'error');
      console.error('Upload error:', error);
      
      // Reset UI on error
      btnText.textContent = 'Start Upload';
      spinner.style.display = 'none';
      btnIcon.innerHTML = '<i class="fas fa-arrow-up"></i>';
      btnIcon.style.display = 'block';
      uploadBtn.disabled = false;
      uploadProgress.style.display = 'none';
    }
  });
  
  function showStatus(message, type) {
    uploadStatus.textContent = message;
    uploadStatus.className = `status-message ${type}`;
    uploadStatus.style.display = 'flex';
    
    setTimeout(() => {
      uploadStatus.style.opacity = '0';
      setTimeout(() => {
        uploadStatus.style.display = 'none';
        uploadStatus.style.opacity = '1';
      }, 300);
    }, 5000);
  }
  
  // Search functionality
  const searchInput = document.querySelector('.search-input');
  const videoItems = document.querySelectorAll('.video-item');
  
  searchInput.addEventListener('input', function() {
    const searchTerm = this.value.toLowerCase();
    
    videoItems.forEach(item => {
      const title = item.querySelector('.video-title').textContent.toLowerCase();
      if (title.includes(searchTerm)) {
        item.style.display = 'flex';
      } else {
        item.style.display = 'none';
      }
    });
  });
  
  // Download buttons
  document.querySelectorAll('.dropdown-menu a').forEach(link => {
    link.addEventListener('click', function(e) {
      e.preventDefault();
      const quality = this.getAttribute('data-quality');
      const videoTitle = this.closest('.video-item').querySelector('.video-title').textContent;
      
      // Show downloading animation
      const dropdown = this.closest('.dropdown');
      const downloadBtn = dropdown.querySelector('.download-btn');
      const btnText = downloadBtn.querySelector('span');
      const btnIcon = downloadBtn.querySelector('i');
      
      const originalText = btnText.textContent;
      const originalIcon = btnIcon.className;
      
      btnText.textContent = 'Downloading...';
      btnIcon.className = 'fas fa-spinner fa-spin';
      
      // Simulate download
      setTimeout(() => {
        btnText.textContent = 'Downloaded!';
        btnIcon.className = 'fas fa-check';
        
        setTimeout(() => {
          btnText.textContent = originalText;
          btnIcon.className = originalIcon;
        }, 1500);
      }, 2000);
      
      // Show notification
      showNotification(`Starting download: ${videoTitle} (${quality.toUpperCase()})`);
    });
  });
  
  function showNotification(message) {
    const notification = document.createElement('div');
    notification.className = 'notification';
    notification.innerHTML = `
      <i class="fas fa-check-circle"></i>
      <span>${message}</span>
    `;
    document.body.appendChild(notification);
    
    setTimeout(() => {
      notification.classList.add('show');
    }, 10);
    
    setTimeout(() => {
      notification.classList.remove('show');
      setTimeout(() => {
        notification.remove();
      }, 300);
    }, 3000);
  }
  
  // Add notification styles dynamically
  const notificationStyles = document.createElement('style');
  notificationStyles.textContent = `
    .notification {
      position: fixed;
      bottom: 20px;
      right: 20px;
      background: white;
      color: var(--success-dark);
      padding: 15px 20px;
      border-radius: 8px;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
      display: flex;
      align-items: center;
      gap: 10px;
      transform: translateY(100px);
      opacity: 0;
      transition: all 0.3s ease;
      z-index: 1000;
    }
    
    .notification.show {
      transform: translateY(0);
      opacity: 1;
    }
    
    .notification i {
      font-size: 1.2rem;
    }
  `;
  document.head.appendChild(notificationStyles);
});


</script>