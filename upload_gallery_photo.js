/**
 * Gallery Photo Upload System
 * Handles manual uploads and adding photos from events to gallery
 */

class GalleryPhotoManager {
    constructor() {
        this.currentTab = 'upload-new';
        this.selectedPhoto = null;
        this.filteredPhotos = [];
        
        this.init();
    }
    
    init() {
        this.setupTabs();
        this.setupFileUpload();
        this.setupEventListeners();
        this.setupSearch();
        this.setupModal();
        this.setupCharacterCounter();
        
        console.log('Gallery Photo Manager initialized');
    }
    
    setupTabs() {
        const tabButtons = document.querySelectorAll('.tab-btn');
        tabButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                const tabId = btn.dataset.tab;
                this.switchTab(tabId);
            });
        });
    }
    
    switchTab(tabId) {
        // Update active tab button
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.classList.remove('active');
            if (btn.dataset.tab === tabId) {
                btn.classList.add('active');
            }
        });
        
        // Update active tab content
        document.querySelectorAll('.tab-content').forEach(content => {
            content.classList.remove('active');
            if (content.id === tabId) {
                content.classList.add('active');
            }
        });
        
        this.currentTab = tabId;
        
        // Reset form if switching to upload tab
        if (tabId === 'upload-new') {
            this.resetUploadForm();
        }
    }
    
    setupFileUpload() {
        const uploadArea = document.getElementById('uploadArea');
        const fileInput = document.getElementById('fileInput');
        const browseBtn = document.getElementById('browseBtn');
        const previewImg = document.getElementById('previewImg');
        const previewContainer = document.getElementById('previewContainer');
        const removePreview = document.getElementById('removePreview');
        const selectedFile = document.getElementById('selectedFile');
        
        // Click on upload area
        uploadArea.addEventListener('click', () => {
            fileInput.click();
        });
        
        // Browse button
        if (browseBtn) {
            browseBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                fileInput.click();
            });
        }
        
        // File input change
        fileInput.addEventListener('change', (e) => {
            const file = e.target.files[0];
            if (file) {
                this.validateAndPreviewFile(file);
            }
        });
        
        // Drag and drop
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            uploadArea.addEventListener(eventName, this.preventDefaults, false);
        });
        
        ['dragenter', 'dragover'].forEach(eventName => {
            uploadArea.addEventListener(eventName, () => {
                uploadArea.style.borderColor = '#667eea';
                uploadArea.style.background = '#f1f5f9';
            });
        });
        
        ['dragleave', 'drop'].forEach(eventName => {
            uploadArea.addEventListener(eventName, () => {
                uploadArea.style.borderColor = '#cbd5e1';
                uploadArea.style.background = '#f8fafc';
            });
        });
        
        uploadArea.addEventListener('drop', (e) => {
            const file = e.dataTransfer.files[0];
            if (file) {
                this.validateAndPreviewFile(file);
            }
        });
        
        // Remove preview
        if (removePreview) {
            removePreview.addEventListener('click', () => {
                previewContainer.style.display = 'none';
                previewImg.src = '';
                fileInput.value = '';
                if (selectedFile) selectedFile.innerHTML = '';
            });
        }
    }
    
    preventDefaults(e) {
        e.preventDefault();
        e.stopPropagation();
    }
    
    validateAndPreviewFile(file) {
        // Validate file type
        const validTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
        if (!validTypes.includes(file.type)) {
            this.showError('Please select a valid image file (JPG, PNG, GIF, WebP).');
            return;
        }
        
        // Validate file size (20MB)
        const maxSize = 20 * 1024 * 1024;
        if (file.size > maxSize) {
            const fileSizeMB = (file.size / (1024 * 1024)).toFixed(2);
            this.showError(`File size (${fileSizeMB} MB) exceeds 20MB limit.`);
            return;
        }
        
        // Show file info
        const selectedFile = document.getElementById('selectedFile');
        if (selectedFile) {
            selectedFile.innerHTML = `
                <i class="fas fa-file-image"></i>
                <strong>${file.name}</strong>
                <span>(${this.formatFileSize(file.size)})</span>
            `;
        }
        
        // Show preview
        const reader = new FileReader();
        reader.onload = (e) => {
            const previewImg = document.getElementById('previewImg');
            const previewContainer = document.getElementById('previewContainer');
            
            if (previewImg && previewContainer) {
                previewImg.src = e.target.result;
                previewContainer.style.display = 'block';
                
                // Scroll to preview
                previewContainer.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            }
        };
        reader.readAsDataURL(file);
    }
    
    formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
    }
    
    setupEventListeners() {
        // Reset button
        const resetBtn = document.getElementById('resetBtn');
        if (resetBtn) {
            resetBtn.addEventListener('click', (e) => {
                e.preventDefault();
                this.resetUploadForm();
            });
        }
        
        // Modal buttons
        const modalCancel = document.getElementById('modalCancel');
        const modalAddBtn = document.getElementById('modalAddBtn');
        const modalClose = document.getElementById('modalClose');
        
        if (modalCancel) modalCancel.addEventListener('click', () => this.closeModal());
        if (modalClose) modalClose.addEventListener('click', () => this.closeModal());
        if (modalAddBtn) modalAddBtn.addEventListener('click', () => this.addToGallery());
        
        // Close modal on backdrop click
        const modal = document.getElementById('previewModal');
        if (modal) {
            modal.addEventListener('click', (e) => {
                if (e.target === modal) {
                    this.closeModal();
                }
            });
        }
        
        // Escape key to close modal
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                this.closeModal();
            }
        });
    }
    
    resetUploadForm() {
        const fileInput = document.getElementById('fileInput');
        const previewContainer = document.getElementById('previewContainer');
        const previewImg = document.getElementById('previewImg');
        const selectedFile = document.getElementById('selectedFile');
        const description = document.getElementById('description');
        const charCount = document.getElementById('charCount');
        
        if (fileInput) fileInput.value = '';
        if (previewContainer) previewContainer.style.display = 'none';
        if (previewImg) previewImg.src = '';
        if (selectedFile) selectedFile.innerHTML = '';
        if (description) description.value = '';
        if (charCount) charCount.textContent = '0';
    }
    
    setupSearch() {
        const searchInput = document.getElementById('searchInput');
        if (!searchInput) return;
        
        searchInput.addEventListener('input', (e) => {
            const searchTerm = e.target.value.toLowerCase();
            this.filterPhotos(searchTerm);
        });
    }
    
    filterPhotos(searchTerm) {
        const photoCards = document.querySelectorAll('.photo-card');
        let visibleCount = 0;
        
        photoCards.forEach(card => {
            const eventName = card.dataset.eventName?.toLowerCase() || '';
            const location = card.dataset.location?.toLowerCase() || '';
            
            if (searchTerm === '' || eventName.includes(searchTerm) || location.includes(searchTerm)) {
                card.style.display = 'block';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });
        
        // Update count
        const currentCount = document.getElementById('currentCount');
        if (currentCount) {
            currentCount.textContent = visibleCount;
        }
    }
    
    setupModal() {
        // Event delegation for photo cards
        const photosGrid = document.getElementById('photosGrid');
        if (!photosGrid) return;
        
        photosGrid.addEventListener('click', (e) => {
            const addBtn = e.target.closest('.add-btn');
            const viewBtn = e.target.closest('.view-btn');
            const photoImg = e.target.closest('.photo-img-container img');
            
            const card = e.target.closest('.photo-card');
            if (!card) return;
            
            if (addBtn || viewBtn || photoImg) {
                e.preventDefault();
                this.selectPhoto(card);
                
                if (addBtn) {
                    this.addToGallery();
                } else if (viewBtn || photoImg) {
                    this.showModal();
                }
            }
        });
    }
    
    selectPhoto(card) {
        this.selectedPhoto = {
            photo_url: card.dataset.url,
            event_id: card.dataset.eventId,
            event_name: card.dataset.eventName,
            location: card.dataset.location,
            photo_id: card.dataset.id
        };
        
        console.log('Selected photo:', this.selectedPhoto);
    }
    
    showModal() {
        if (!this.selectedPhoto) return;
        
        const modal = document.getElementById('previewModal');
        const modalImage = document.getElementById('modalImage');
        const modalEventName = document.getElementById('modalEventName');
        const modalEventLocation = document.getElementById('modalEventLocation');
        const modalEventDate = document.getElementById('modalEventDate');
        
        if (!modal || !modalImage) return;
        
        // Update modal content
        modalImage.src = this.selectedPhoto.photo_url;
        
        if (modalEventName) {
            modalEventName.textContent = this.selectedPhoto.event_name || 'Event Photo';
        }
        
        if (modalEventLocation) {
            modalEventLocation.innerHTML = `<i class="fas fa-map-marker-alt"></i> ${this.selectedPhoto.location || 'Location not specified'}`;
        }
        
        // Show modal
        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }
    
    closeModal() {
        const modal = document.getElementById('previewModal');
        if (modal) {
            modal.style.display = 'none';
            document.body.style.overflow = 'auto';
        }
        this.selectedPhoto = null;
    }
    
    addToGallery() {
        if (!this.selectedPhoto || !this.selectedPhoto.photo_url) {
            this.showToast('Please select a photo first', 'error');
            return;
        }
        
        // Check if form exists
        const addPhotoForm = document.getElementById('addPhotoForm');
        const addPhotoUrl = document.getElementById('addPhotoUrl');
        const addEventId = document.getElementById('addEventId');
        
        if (addPhotoForm && addPhotoUrl && addEventId) {
            addPhotoUrl.value = this.selectedPhoto.photo_url;
            addEventId.value = this.selectedPhoto.event_id;
            
            // Submit form
            addPhotoForm.submit();
            
            // Show success message
            this.showToast('Photo added to gallery!', 'success');
            
            // Close modal
            this.closeModal();
        } else {
            console.error('Form elements not found');
            this.showToast('Error: Form not found', 'error');
        }
    }
    
    setupCharacterCounter() {
        const description = document.getElementById('description');
        const charCount = document.getElementById('charCount');
        
        if (description && charCount) {
            description.addEventListener('input', () => {
                const length = description.value.length;
                charCount.textContent = length;
                
                // Update color based on length
                if (length > 450) {
                    charCount.style.color = '#e53e3e';
                } else if (length > 400) {
                    charCount.style.color = '#dd6b20';
                } else {
                    charCount.style.color = '#718096';
                }
            });
        }
    }
    
    showToast(message, type = 'success') {
        const toast = document.getElementById('successToast');
        const toastMessage = document.getElementById('toastMessage');
        
        if (!toast || !toastMessage) return;
        
        // Update toast style based on type
        if (type === 'error') {
            toast.style.background = '#e53e3e';
            toast.querySelector('.toast-icon i').className = 'fas fa-exclamation-circle';
        } else {
            toast.style.background = '#38a169';
            toast.querySelector('.toast-icon i').className = 'fas fa-check-circle';
        }
        
        toastMessage.textContent = message;
        toast.style.display = 'flex';
        
        // Hide after 3 seconds
        setTimeout(() => {
            toast.style.display = 'none';
        }, 3000);
    }
    
    showError(message) {
        // Create temporary error message
        const errorDiv = document.createElement('div');
        errorDiv.className = 'alert error';
        errorDiv.innerHTML = `<i class="fas fa-exclamation-circle"></i> ${message}`;
        
        // Add to current tab
        const currentTab = document.querySelector('.tab-content.active');
        if (currentTab) {
            const messagesDiv = currentTab.querySelector('.messages') || currentTab;
            messagesDiv.insertBefore(errorDiv, messagesDiv.firstChild);
            
            // Remove after 5 seconds
            setTimeout(() => {
                errorDiv.remove();
            }, 5000);
        }
    }
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    // Set initial tab
    const initialTab = document.querySelector('.tab-btn.active');
    if (initialTab) {
        const tabId = initialTab.dataset.tab;
        document.getElementById(tabId)?.classList.add('active');
    }
    
    // Initialize manager
    window.galleryManager = new GalleryPhotoManager();
    console.log('Gallery system ready');
});

// Helper function to format dates
function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });
}