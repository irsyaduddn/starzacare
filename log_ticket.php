<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Starza Care - IT Helpdesk System</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        body {
            background-image: url('assets/img/StarzaCare_LogTicketPage_Desktop.png');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
        }
        @media (max-width: 768px) {
            body {
                background-image: url('assets/img/StarzaCare_LogTicketPage_Mobile.png');
            }
        }
    </style>
</head>

<body>
    <div class="glass-bg"></div>
    <div class="glass-bg-2"></div>

    <div class="container">
        <header>
            <div class="logo">
                <img src="assets/img/StarzaCare Black-Photoroom.png" alt="Starza Care Logo">
            </div>
        </header>

        <main class="card">
            <form id="ticketForm" class="ticket-form">

                <section class="form-section">
                    <h2><span class="icon">👤</span> Customer Details</h2>
                    <div class="input-grid">
                        <div class="input-group">
                            <label for="user_name">Full Name *</label>
                            <input type="text" id="user_name" name="user_name" required minlength="8"
                                placeholder="Ahmad Bin Razak">
                        </div>
                        <div class="input-group">
                            <label for="company_name">Company Name *</label>
                            <input type="text" id="company_name" name="company_name" required
                                placeholder="e.g. Jabatan Perdana Menteri">
                        </div>
                        <!-- Hidden contract_no filled by QR or left blank -->
                        <input type="hidden" id="contract_no" name="contract_no" value="">
                        <div class="input-group full-width">
                            <label for="address">Address *</label>
                            <input type="text" id="address" name="address" required
                                placeholder="e.g. Bahagian Teknologi Maklumat, Setia Perdana 3 Aras 1">
                        </div>
                        <div class="input-group">
                            <label for="poscode">Postcode *</label>
                            <input type="text" id="poscode" name="poscode" required pattern="\d{5}" maxlength="5"
                                placeholder="e.g. 62502" title="Postcode must be exactly 5 digits">
                        </div>
                        <div class="input-group">
                            <label for="negeri">State (Negeri) *</label>
                            <select id="negeri" name="negeri" required
                                style="width: 100%; padding: 0.8rem; background: rgba(15, 23, 42, 0.6); border: 1px solid var(--border-color); color: var(--text-primary); border-radius: 0;">
                                <option value="" disabled selected>Select State</option>
                                <option value="Johor">Johor</option>
                                <option value="Kedah">Kedah</option>
                                <option value="Kelantan">Kelantan</option>
                                <option value="Melaka">Melaka</option>
                                <option value="Negeri Sembilan">Negeri Sembilan</option>
                                <option value="Pahang">Pahang</option>
                                <option value="Perak">Perak</option>
                                <option value="Perlis">Perlis</option>
                                <option value="Pulau Pinang">Pulau Pinang</option>
                                <option value="Sabah">Sabah</option>
                                <option value="Sarawak">Sarawak</option>
                                <option value="Selangor">Selangor</option>
                                <option value="Terengganu">Terengganu</option>
                                <option value="W.P. Kuala Lumpur">W.P. Kuala Lumpur</option>
                                <option value="W.P. Labuan">W.P. Labuan</option>
                                <option value="W.P. Putrajaya">W.P. Putrajaya</option>
                            </select>
                        </div>
                        <div class="input-group">
                            <label for="contact_number">Contact Number *</label>
                            <input type="tel" id="contact_number" name="contact_number" required
                                placeholder="+60 115467666">
                        </div>
                        <div class="input-group">
                            <label for="email">Email Address *</label>
                            <input type="email" id="email" name="email" required placeholder="ahmad@jpm.gov.my">
                        </div>
                    </div>
                </section>

                <div class="divider"></div>

                <section class="form-section">
                    <h2><span class="icon">💻</span> Problem Description</h2>
                    <div class="input-grid">
                        <div class="input-group">
                            <label for="serial_number">Serial Number *</label>
                            <input type="text" id="serial_number" name="serial_number" required
                                placeholder="e.g. SN12345678">
                        </div>
                        <div class="input-group">
                            <label for="model">Model *</label>
                            <input type="text" id="model" name="model" required placeholder="e.g. HP Elitebook">
                        </div>
                        <div class="input-group full-width">
                            <label for="problem_description">Problem Description *</label>
                            <textarea id="problem_description" name="problem_description" rows="4" required
                                placeholder="Describe the issue you are facing..."></textarea>
                        </div>
                        <div class="input-group full-width">
                            <label for="remark">Remark (Optional)</label>
                            <textarea id="remark" name="remark" rows="2"
                                placeholder="Any additional notes..."></textarea>
                        </div>
                    </div>
                </section>

                <div class="form-actions" style="gap: 1rem;">
                    <a href="index.php" class="btn-secondary"
                        style="margin-top: 0; text-decoration: none; display: flex; align-items: center; justify-content: center; background-color: var(--text-secondary); color: var(--bg-color); border-color: var(--text-secondary);">
                        Back to Home
                    </a>
                    <button type="submit" id="submitBtn" class="btn-primary">
                        <span class="btn-text">Submit Ticket</span>
                        <div class="loader-spinner"></div>
                    </button>
                </div>
            </form>

            <div id="successMessage" class="success-message hidden">
                <div class="success-icon">✓</div>
                <h3>Ticket Logged Successfully!</h3>
                <p>Your ticket ID is <strong id="displayTicketId">#STZ-1001</strong>.</p>
                <p>An email notification has been sent to you.</p>
                <div style="display: flex; justify-content: center; margin-top: 3rem;">
                    <a href="index.php" class="btn-primary"
                        style="text-decoration: none; padding: 1rem 2.5rem; border-radius: 0; min-width: 200px;">
                        <span class="btn-text">Back to Home</span>
                    </a>
                </div>
            </div>
        </main>

        <footer>
            <p>&copy; 2026 Starza Corporation Sdn Bhd</p>
        </footer>
    </div>

    <script src="assets/js/main.js?v=5"></script>
</body>

</html>
