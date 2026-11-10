function openPortfolio() {
    document.getElementById('landing-screen').style.display = 'none';
    document.getElementById('main-dashboard').style.display = 'block';
}

function showSection(sectionId) {
    // Hide all sections first
    document.querySelectorAll('.content-section').forEach(sec => {
        sec.style.display = 'none';
    });
    
    // Normalize target ID (supports both 'skills' and 'skills-section')
    let targetId = sectionId;
    if (!targetId.endsWith('-section')) {
        targetId += '-section';
    }

    // Show the target section if it exists
    const target = document.getElementById(targetId);
    if (target) {
        target.style.display = 'block';
    }
}

// Automatically handle post-save page reloads
window.addEventListener('DOMContentLoaded', () => {
    const urlParams = new URLSearchParams(window.location.search);
    
    // Check if the URL has a status parameter (e.g., ?status=success)
    if (urlParams.has('status')) {
        // Automatically bypass the landing screen and open the dashboard
        openPortfolio();
        
        // Show the CMS section so the user sees their updated form
        showSection('cms');
        
        // Optional: Display a popup alert based on the status
        if (urlParams.get('status') === 'success') {
            alert('Portfolio records updated successfully!');
        } else {
            alert('Error updating portfolio. Please try again.');
        }
    }
});