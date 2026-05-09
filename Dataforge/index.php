<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dataforge - Data Cleaning & Analytics System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-dark bg-dark navbar-expand-lg sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-database"></i> Dataforge
            </a>
            <span class="navbar-text text-light ms-3">Data Cleaning & Analytics System</span>
        </div>
    </nav>

    <div class="container-fluid mt-4">
        <!-- Step Indicator -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="step-indicator">
                    <div class="step active" id="step-upload">
                        <span class="step-number">1</span>
                        <span class="step-title">Upload</span>
                    </div>
                    <div class="step" id="step-profile">
                        <span class="step-number">2</span>
                        <span class="step-title">Profile</span>
                    </div>
                    <div class="step" id="step-clean">
                        <span class="step-number">3</span>
                        <span class="step-title">Clean</span>
                    </div>
                    <div class="step" id="step-analyze">
                        <span class="step-number">4</span>
                        <span class="step-title">Analyze</span>
                    </div>
                    <div class="step" id="step-visualize">
                        <span class="step-number">5</span>
                        <span class="step-title">Visualize</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Sidebar -->
            <div class="col-lg-3">
                <div class="card sticky-top" style="top: 100px;">
                    <div class="card-header bg-primary text-white">
                        <h5><i class="fas fa-tasks"></i> Workflow</h5>
                    </div>
                    <div class="card-body">
                        <div id="workflow-status">
                            <p class="text-muted">No file loaded yet</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-lg-9">
                <!-- STEP 1: Upload -->
                <div id="upload-section" class="content-section">
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h5><i class="fas fa-cloud-upload-alt"></i> Step 1: Upload Dataset</h5>
                        </div>
                        <div class="card-body">
                            <div class="upload-area" id="uploadArea" style="position: relative;">
                                <div class="text-center py-5" style="pointer-events: none; width: 100%;">
                                    <i class="fas fa-file-csv fa-3x text-primary mb-3"></i>
                                    <h5>Drag & Drop or Click to Upload</h5>
                                    <p class="text-muted">Supported: CSV, XLS, XLSX</p>
                                </div>
                                <input type="file" id="fileInput" accept=".csv,.xls,.xlsx" style="display: none;">
                            </div>
                            <div id="uploadStatus" class="mt-3"></div>
                        </div>
                    </div>
                </div>

                <!-- STEP 2: Profile -->
                <div id="profile-section" class="content-section" style="display: none;">
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h5><i class="fas fa-chart-bar"></i> Step 2: Data Profile</h5>
                        </div>
                        <div class="card-body">
                            <div id="profileContent"></div>
                        </div>
                    </div>
                </div>

                <!-- STEP 3: Clean -->
                <div id="clean-section" class="content-section" style="display: none;">
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h5><i class="fas fa-broom"></i> Step 3: Data Cleaning</h5>
                        </div>
                        <div class="card-body">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="checkbox" id="removeMissing">
                                        <label class="form-check-label">Remove Missing Values</label>
                                    </div>
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="checkbox" id="removeDuplicates">
                                        <label class="form-check-label">Remove Duplicates</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="checkbox" id="standardize">
                                        <label class="form-check-label">Standardize Formats (Trim, Lowercase)</label>
                                    </div>
                                </div>
                            </div>
                            <button class="btn btn-success" onclick="startCleaning()">
                                <i class="fas fa-play"></i> Apply Cleaning Operations
                            </button>
                            <div id="cleaningStatus" class="mt-3"></div>
                        </div>
                    </div>
                </div>

                <!-- STEP 4: Analyze -->
                <div id="analyze-section" class="content-section" style="display: none;">
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h5><i class="fas fa-microscope"></i> Step 4: Data Analysis</h5>
                        </div>
                        <div class="card-body">
                            <button class="btn btn-info" onclick="startAnalysis()">
                                <i class="fas fa-play"></i> Generate Insights
                            </button>
                            <div id="analysisContent" class="mt-3"></div>
                        </div>
                    </div>
                </div>

                <!-- STEP 5: Visualize -->
                <div id="visualize-section" class="content-section" style="display: none;">
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h5><i class="fas fa-chart-line"></i> Step 5: Visualization</h5>
                        </div>
                        <div class="card-body">
                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <label for="chartType" class="form-label">Chart Type:</label>
                                    <select class="form-select" id="chartType">
                                        <option value="">Select Chart Type</option>
                                        <option value="bar">Bar Chart</option>
                                        <option value="line">Line Chart</option>
                                        <option value="pie">Pie Chart</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label for="xColumn" class="form-label">X-Axis (Category):</label>
                                    <select class="form-select" id="xColumn"></select>
                                </div>
                                <div class="col-md-4">
                                    <label for="yColumn" class="form-label">Y-Axis (Value):</label>
                                    <select class="form-select" id="yColumn"></select>
                                </div>
                            </div>
                            <button class="btn btn-warning" onclick="generateChart()">
                                <i class="fas fa-chart-pie"></i> Generate Chart
                            </button>
                            <div id="chartContainer" class="mt-4"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Data Tables Section -->
        <div class="row mt-4">
            <div class="col-12">
                <ul class="nav nav-tabs" id="dataTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="original-tab" data-bs-toggle="tab" data-bs-target="#original-tab-pane" type="button">
                            Original Data
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="cleaned-tab" data-bs-toggle="tab" data-bs-target="#cleaned-tab-pane" type="button">
                            Cleaned Data
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="comparison-tab" data-bs-toggle="tab" data-bs-target="#comparison-tab-pane" type="button">
                            Comparison
                        </button>
                    </li>
                </ul>
                <div class="tab-content" id="dataTabContent">
                    <div class="tab-pane fade show active" id="original-tab-pane">
                        <div class="table-responsive mt-3">
                            <table class="table table-striped table-sm" id="originalTable">
                                <thead></thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="cleaned-tab-pane">
                        <div class="table-responsive mt-3">
                            <table class="table table-striped table-sm" id="cleanedTable">
                                <thead></thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="comparison-tab-pane">
                        <div class="table-responsive mt-3">
                            <table class="table table-striped table-sm" id="comparisonTable">
                                <thead></thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Loading Spinner -->
    <div id="loadingSpinner" class="spinner" style="display: none;">
        <div class="spinner-content">
            <div class="spinner-circle"></div>
            <p>Processing...</p>
        </div>
    </div>

    <!-- Debug Console -->
    <div id="debugConsole" style="position: fixed; bottom: 0; right: 0; width: 400px; max-height: 300px; background: #1e1e1e; color: #00ff00; font-family: monospace; font-size: 11px; overflow-y: auto; display: none; z-index: 9998; border: 1px solid #333; border-radius: 4px 4px 0 0;">
        <div style="padding: 8px; border-bottom: 1px solid #333; cursor: pointer;" onclick="document.getElementById('debugConsole').style.display='none'">
            Debug Console <button class="btn btn-sm btn-danger" style="float: right; padding: 2px 8px;">×</button>
        </div>
        <div id="debugOutput" style="padding: 8px; max-height: 250px; overflow-y: auto;"></div>
    </div>

    <script>
        // Override console.log for debugging
        const originalLog = console.log;
        const debugOutput = document.getElementById('debugOutput');
        const debugConsole = document.getElementById('debugConsole');
        
        console.log = function(...args) {
            originalLog(...args);
            if (debugConsole && debugOutput) {
                debugConsole.style.display = 'block';
                const message = args.map(a => typeof a === 'object' ? JSON.stringify(a) : String(a)).join(' ');
                debugOutput.innerHTML += '<div>► ' + new Date().toLocaleTimeString() + ': ' + message + '</div>';
                debugOutput.parentElement.scrollTop = debugOutput.parentElement.scrollHeight;
            }
        };
        
        // Keyboard shortcut to toggle debug (Ctrl+Shift+D)
        document.addEventListener('keydown', function(e) {
            if (e.ctrlKey && e.shiftKey && e.code === 'KeyD') {
                debugConsole.style.display = debugConsole.style.display === 'none' ? 'block' : 'none';
            }
        });
    </script>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
    <script src="assets/js/main.js"></script>
</body>
</html>
