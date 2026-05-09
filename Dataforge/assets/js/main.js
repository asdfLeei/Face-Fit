// Dataforge - Main JavaScript

let currentFileId = null;
let currentData = null;
let currentHeaders = [];
let currentProfile = null;

// Initialize
$(document).ready(function() {
    console.log('Document ready - initializing Dataforge');
    setupUploadArea();
    setupWorkflow();
});

// Setup Upload Area - Fixed with better error handling
function setupUploadArea() {
    console.log('Setting up upload area');
    
    const uploadArea = document.getElementById('uploadArea');
    const fileInput = document.getElementById('fileInput');
    
    if (!uploadArea || !fileInput) {
        console.error('Upload area or file input not found');
        return;
    }
    
    // Click handler - simplified
    uploadArea.addEventListener('click', function(e) {
        console.log('Upload area clicked');
        e.stopPropagation();
        fileInput.click();
    });
    
    // Make upload area cursor pointer
    uploadArea.style.cursor = 'pointer';

    // Drag over
    uploadArea.addEventListener('dragover', function(e) {
        e.preventDefault();
        e.stopPropagation();
        uploadArea.classList.add('dragover');
    });

    // Drag leave
    uploadArea.addEventListener('dragleave', function(e) {
        e.preventDefault();
        e.stopPropagation();
        uploadArea.classList.remove('dragover');
    });

    // Drop
    uploadArea.addEventListener('drop', function(e) {
        e.preventDefault();
        e.stopPropagation();
        uploadArea.classList.remove('dragover');
        const files = e.dataTransfer.files;
        if (files.length > 0) {
            console.log('File dropped:', files[0].name);
            handleFileUpload(files[0]);
        }
    });

    // File input change
    fileInput.addEventListener('change', function() {
        if (this.files.length > 0) {
            console.log('File selected:', this.files[0].name);
            handleFileUpload(this.files[0]);
        }
    });
}

// Handle File Upload - Fixed
function handleFileUpload(file) {
    console.log('Uploading file:', file.name, 'Size:', file.size);
    
    // Validate file
    const allowedTypes = ['.csv', '.xls', '.xlsx'];
    const fileName = file.name.toLowerCase();
    const hasValidExt = allowedTypes.some(ext => fileName.endsWith(ext));
    
    if (!hasValidExt) {
        showStatus('error', 'Invalid file type. Please upload CSV or Excel files only.');
        return;
    }
    
    if (file.size > 50 * 1024 * 1024) {
        showStatus('error', 'File is too large. Maximum 50MB allowed.');
        return;
    }
    
    showLoading(true);
    
    const formData = new FormData();
    formData.append('file', file);

    fetch('api/upload.php', {
        method: 'POST',
        body: formData
    })
    .then(response => {
        console.log('Upload response status:', response.status);
        return response.json();
    })
    .then(response => {
        console.log('Upload response:', response);
        if (response.success) {
            currentFileId = response.file_id;
            showStatus('success', 'File uploaded successfully! ' + file.name);
            profileData();
        } else {
            showStatus('error', response.message || 'Upload failed');
        }
        showLoading(false);
    })
    .catch(error => {
        console.error('Upload error:', error);
        showStatus('error', 'Upload failed: ' + error.message);
        showLoading(false);
    });
}

// Profile Data - Fixed
function profileData() {
    console.log('Profiling data for file:', currentFileId);
    showLoading(true);

    fetch('api/profile.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ file_id: currentFileId })
    })
    .then(response => {
        console.log('Profile response status:', response.status);
        return response.json();
    })
    .then(response => {
        console.log('Profile response:', response);
        if (response.success) {
            currentData = response.sample_data;
            currentHeaders = response.headers;
            currentProfile = response.profile;

            displayProfile(response);
            updateStepStatus(2);
            populateVisualizationSelects(response.headers);
            showStatus('success', 'Data profiled! ' + response.rows + ' rows, ' + response.columns + ' columns');
        } else {
            showStatus('error', response.message || 'Profiling failed');
        }
        showLoading(false);
    })
    .catch(error => {
        console.error('Profile error:', error);
        showStatus('error', 'Profiling failed: ' + error.message);
        showLoading(false);
    });
}

// Display Profile
function displayProfile(response) {
    let profileHtml = `
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="stat-box rows">
                    <h6>Total Rows</h6>
                    <div class="value">${response.rows}</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-box columns">
                    <h6>Columns</h6>
                    <div class="value">${response.columns}</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-box quality">
                    <h6>Quality Score</h6>
                    <div class="value">${response.quality_score}%</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-box missing">
                    <h6>Missing Values</h6>
                    <div class="value">${calculateTotalMissing(response.profile)}%</div>
                </div>
            </div>
        </div>
    `;

    profileHtml += `
        <h6 class="mt-4 mb-3">Column Details</h6>
        <div class="table-responsive">
            <table class="table table-hover profile-table">
                <thead class="table-light">
                    <tr>
                        <th>Column Name</th>
                        <th>Data Type</th>
                        <th>Null Count</th>
                        <th>Unique Values</th>
                        <th>Missing %</th>
                    </tr>
                </thead>
                <tbody>
    `;

    response.profile.forEach(col => {
        const badgeClass = `data-type-badge ${col.data_type}`;
        profileHtml += `
            <tr>
                <td><strong>${col.column_name}</strong></td>
                <td><span class="${badgeClass}">${col.data_type}</span></td>
                <td>${col.null_count}</td>
                <td>${col.unique_count}</td>
                <td>
                    <div class="progress" style="height: 20px;">
                        <div class="progress-bar ${col.missing_percentage > 50 ? 'bg-danger' : 'bg-success'}" 
                             style="width: ${col.missing_percentage}%">
                            ${col.missing_percentage}%
                        </div>
                    </div>
                </td>
            </tr>
        `;
    });

    profileHtml += `
                </tbody>
            </table>
        </div>
    `;

    $('#profileContent').html(profileHtml);
    loadOriginalData();
    
    // Show next steps
    $('#profile-section').fadeIn();
    $('#clean-section').fadeIn();
    $('#analyze-section').fadeIn();
    $('#visualize-section').fadeIn();
}

// Calculate Total Missing
function calculateTotalMissing(profile) {
    let totalMissing = 0;
    profile.forEach(col => {
        totalMissing += col.missing_percentage;
    });
    return (totalMissing / profile.length).toFixed(2);
}

// Start Cleaning
function startCleaning() {
    showLoading(true);

    const operations = [];

    if ($('#removeMissing').is(':checked')) {
        operations.push({ type: 'remove_missing', params: {} });
    }

    if ($('#removeDuplicates').is(':checked')) {
        operations.push({ type: 'remove_duplicates', params: {} });
    }

    if ($('#standardize').is(':checked')) {
        operations.push({ type: 'standardize', params: { format: 'trim' } });
    }

    if (operations.length === 0) {
        showStatus('error', 'Please select at least one cleaning operation');
        showLoading(false);
        return;
    }

    $.ajax({
        url: 'api/clean.php',
        type: 'POST',
        data: JSON.stringify({
            file_id: currentFileId,
            operations: operations
        }),
        contentType: 'application/json',
        success: function(response) {
            if (response.success) {
                displayCleaningResults(response);
                loadCleanedData();
                updateStepStatus(3);
                showStatus('success', 'Data cleaned! ' + response.rows_removed + ' rows removed.');
            } else {
                showStatus('error', response.message);
            }
        },
        error: function() {
            showStatus('error', 'Cleaning failed. Please try again.');
        },
        complete: function() {
            showLoading(false);
        }
    });
}

// Display Cleaning Results
function displayCleaningResults(response) {
    let cleaningHtml = `
        <div class="row mb-3">
            <div class="col-md-4">
                <div class="card border-info">
                    <div class="card-body text-center">
                        <h6>Original Rows</h6>
                        <h4 class="text-info">${response.original_rows}</h4>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-success">
                    <div class="card-body text-center">
                        <h6>Cleaned Rows</h6>
                        <h4 class="text-success">${response.cleaned_rows}</h4>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-warning">
                    <div class="card-body text-center">
                        <h6>Rows Removed</h6>
                        <h4 class="text-warning">${response.rows_removed}</h4>
                    </div>
                </div>
            </div>
        </div>
        <h6 class="mt-4">Operations Applied</h6>
        <ul class="list-group">
    `;

    response.operations.forEach(op => {
        cleaningHtml += `
            <li class="list-group-item">
                <strong>${op.operation.replace(/_/g, ' ')}</strong> - ${op.affected} rows affected
            </li>
        `;
    });

    cleaningHtml += `</ul>`;
    $('#cleaningStatus').html(cleaningHtml);
}

// Start Analysis
function startAnalysis() {
    showLoading(true);

    $.ajax({
        url: 'api/analyze.php',
        type: 'POST',
        data: JSON.stringify({
            file_id: currentFileId,
            use_original: false
        }),
        contentType: 'application/json',
        success: function(response) {
            if (response.success) {
                displayAnalysis(response);
                updateStepStatus(4);
                showStatus('success', 'Analysis complete!');
            } else {
                showStatus('error', response.message);
            }
        },
        error: function() {
            showStatus('error', 'Analysis failed. Please try again.');
        },
        complete: function() {
            showLoading(false);
        }
    });
}

// Display Analysis
function displayAnalysis(response) {
    let analysisHtml = '<div class="row">';
    
    Object.keys(response.insights).forEach((column, index) => {
        const insight = response.insights[column];
        let insightContent = '';

        if (insight.summary) {
            insightContent += `
                <div class="insight-card">
                    <h6>${column} - Summary Statistics</h6>
                    <p><strong>Count:</strong> ${insight.summary.count}</p>
                    <p><strong>Min:</strong> ${insight.summary.min}</p>
                    <p><strong>Max:</strong> ${insight.summary.max}</p>
                    <p><strong>Mean:</strong> ${insight.summary.mean}</p>
                    <p><strong>Median:</strong> ${insight.summary.median}</p>
                </div>
            `;
        }

        if (insight.most_frequent) {
            insightContent += `
                <div class="insight-card">
                    <h6>${column} - Most Frequent Values</h6>
            `;
            Object.entries(insight.most_frequent).forEach(([value, count]) => {
                insightContent += `<p><strong>${value}:</strong> ${count} occurrences</p>`;
            });
            insightContent += `</div>`;
        }

        analysisHtml += `<div class="col-md-6">${insightContent}</div>`;
    });

    analysisHtml += '</div>';
    $('#analysisContent').html(analysisHtml);
}

// Generate Chart
function generateChart() {
    const chartType = $('#chartType').val();
    const xColumn = $('#xColumn').val();
    const yColumn = $('#yColumn').val();

    if (!chartType || !xColumn) {
        showStatus('error', 'Please select chart type and columns');
        return;
    }

    showLoading(true);

    $.ajax({
        url: 'api/visualize.php',
        type: 'POST',
        data: JSON.stringify({
            file_id: currentFileId,
            chart_type: chartType,
            x_column: xColumn,
            y_column: yColumn || xColumn,
            use_cleaned: true
        }),
        contentType: 'application/json',
        success: function(response) {
            if (response.success) {
                displayChart(response);
                updateStepStatus(5);
                showStatus('success', 'Chart generated!');
            } else {
                showStatus('error', response.message);
            }
        },
        error: function() {
            showStatus('error', 'Chart generation failed. Please try again.');
        },
        complete: function() {
            showLoading(false);
        }
    });
}

// Display Chart
function displayChart(response) {
    const ctx = document.getElementById('chartContainer');
    
    if (window.currentChart) {
        window.currentChart.destroy();
    }

    const container = $('<div><canvas id="tempChart"></canvas></div>');
    $('#chartContainer').html(container);

    const canvas = document.getElementById('tempChart');
    const config = {
        type: response.chart_type,
        data: response.data,
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    display: true,
                    position: 'top'
                }
            }
        }
    };

    window.currentChart = new Chart(canvas, config);
}

// Load Original Data
function loadOriginalData() {
    $.ajax({
        url: 'api/getdata.php',
        type: 'POST',
        data: JSON.stringify({
            file_id: currentFileId,
            type: 'original',
            limit: 10
        }),
        contentType: 'application/json',
        success: function(response) {
            if (response.success) {
                displayTable('#originalTable', response.data, currentHeaders);
            }
        }
    });
}

// Load Cleaned Data
function loadCleanedData() {
    $.ajax({
        url: 'api/getdata.php',
        type: 'POST',
        data: JSON.stringify({
            file_id: currentFileId,
            type: 'cleaned',
            limit: 10
        }),
        contentType: 'application/json',
        success: function(response) {
            if (response.success) {
                displayTable('#cleanedTable', response.data, currentHeaders);
            }
        }
    });
}

// Display Table
function displayTable(tableId, data, headers) {
    let tableHtml = '<thead><tr>';
    
    headers.forEach(header => {
        tableHtml += `<th>${header}</th>`;
    });
    
    tableHtml += '</tr></thead><tbody>';
    
    data.forEach(row => {
        tableHtml += '<tr>';
        headers.forEach(header => {
            const value = row[header] || '-';
            tableHtml += `<td>${value}</td>`;
        });
        tableHtml += '</tr>';
    });
    
    tableHtml += '</tbody>';
    
    $(tableId).html(tableHtml);
}

// Populate Visualization Selects
function populateVisualizationSelects(headers) {
    let options = '<option value="">Select Column</option>';
    
    headers.forEach(header => {
        options += `<option value="${header}">${header}</option>`;
    });
    
    $('#xColumn').html(options);
    $('#yColumn').html(options);
}

// Update Step Status
function updateStepStatus(step) {
    for (let i = 1; i < step; i++) {
        $(`#step-${['upload', 'profile', 'clean', 'analyze', 'visualize'][i-1]}`).addClass('completed');
    }
    
    const stepNames = ['upload', 'profile', 'clean', 'analyze', 'visualize'];
    $(`#step-${stepNames[step-1]}`).removeClass('completed').addClass('active');
    
    for (let i = step + 1; i <= 5; i++) {
        $(`#step-${stepNames[i-1]}`).removeClass('active').removeClass('completed');
    }
    
    updateWorkflowStatus();
}

// Setup Workflow
function setupWorkflow() {
    updateWorkflowStatus();
}

// Update Workflow Status
function updateWorkflowStatus() {
    let status = '';
    
    if (!currentFileId) {
        status = '<p><small>1. Upload a dataset to begin</small></p>';
    } else {
        status = `
            <p><small><strong>Current File ID:</strong> ${currentFileId}</small></p>
            <p><small>✓ Upload - Done</small></p>
            <p><small>✓ Profile - Done</small></p>
            <p><small>Ready for cleaning...</small></p>
        `;
    }
    
    $('#workflow-status').html(status);
}

// Show Status Message - Fixed
function showStatus(type, message) {
    console.log('Status [' + type + ']:', message);
    
    const icon = type === 'success' ? 'check-circle' : 'exclamation-circle';
    const statusDiv = document.getElementById('uploadStatus');
    
    if (!statusDiv) {
        console.warn('Upload status element not found');
        alert(message);
        return;
    }
    
    const status = document.createElement('div');
    status.className = `status-message ${type}`;
    status.innerHTML = `
        <i class="fas fa-${icon}"></i>
        <span>${message}</span>
    `;
    
    statusDiv.appendChild(status);
    
    setTimeout(() => {
        status.style.opacity = '0';
        status.style.transition = 'opacity 0.3s ease';
        setTimeout(() => {
            status.remove();
        }, 300);
    }, 4000);
}

// Show Loading - Fixed
function showLoading(show) {
    const spinner = document.getElementById('loadingSpinner');
    if (!spinner) {
        console.warn('Loading spinner not found');
        return;
    }
    
    if (show) {
        spinner.style.display = 'flex';
    } else {
        spinner.style.display = 'none';
    }
}
