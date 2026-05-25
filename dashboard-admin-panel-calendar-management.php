<?php
session_start();

require "db.php";
$userEmail = $_SESSION['email'];

$sql = "SELECT * FROM users WHERE vc_email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $userEmail);
$stmt->execute();
$result = $stmt->get_result();

$row = $result->fetch_assoc();

if (!isset($_SESSION["email"])) {
    header("Location: login.php");
    exit();
}
if (isset($_GET["logout"])) {
    session_destroy();
    header("Location: login.php");
    exit();
}

$sqlEvents = "SELECT * FROM events ORDER BY vc_event_id ASC";
$resultEvents = $conn->query($sqlEvents);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ValACE:Dashboard</title>
    <script src="https://kit.fontawesome.com/840376b21f.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="styles.css">
    <style>
        /* Modal Styles */
        #eventModal.modal,
        #editEventModal.modal,
        #addEventModal.modal {
            display: none;
            position: fixed;
            z-index: 9999;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            overflow-y: auto;
            padding: 20px;
        }

        #eventModal .modal-content,
        #editEventModal .modal-content,
        #addEventModal .modal-content {
            background-color: #ffffff;
            margin: 20px auto;
            padding: 25px;
            border: 1px solid #888;
            width: 90%;
            max-width: 600px;
            border-radius: 12px;
            position: relative;
            max-height: calc(100vh - 40px);
            overflow-y: auto;
        }

        /* Custom scrollbar styling */
        #eventModal .modal-content::-webkit-scrollbar,
        #editEventModal .modal-content::-webkit-scrollbar,
        #addEventModal .modal-content::-webkit-scrollbar {
            width: 8px;
        }

        #eventModal .modal-content::-webkit-scrollbar-track,
        #editEventModal .modal-content::-webkit-scrollbar-track,
        #addEventModal .modal-content::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 4px;
        }

        #eventModal .modal-content::-webkit-scrollbar-thumb,
        #editEventModal .modal-content::-webkit-scrollbar-thumb,
        #addEventModal .modal-content::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 4px;
        }

        #eventModal .modal-content::-webkit-scrollbar-thumb:hover,
        #editEventModal .modal-content::-webkit-scrollbar-thumb:hover,
        #addEventModal .modal-content::-webkit-scrollbar-thumb:hover {
            background: #666;
        }

        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
            position: absolute;
            right: 20px;
            top: 15px;
        }

        .close:hover {
            color: black;
        }

        .event-form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .form-group label {
            font-weight: bold;
        }

        .form-group input {
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 20px;
        }

        .btn-save, 
        .btn-cancel {
            padding: 8px 16px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        .btn-save {
            background-color: #4CAF50;
            color: white;
        }

        .btn-cancel {
            background-color: #f44336;
            color: white;
        }

        /* Event item styles */
        .event-item {
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 15px 0;
            padding: 10px;
            width: 100%;
        }

        .event-poster img {
            width: 150px;
            height: 150px;
            margin-bottom: 10px;
        }

        .event-item h4 {
            font-size: 25px;
            font-family: Khula_ExtraBold;
            color: #00104A;
            margin: 10px 0;
        }

        .event-item p {
            font-size: 20px;
            font-family: Khula;
            color: #00104A;
        }

        .modal-content h2 {
            font-size: 30px;
        }

        .event-details {
            margin: 20px;
        }

        .event-poster {
            width: 150px;
            height: 150px;
        }

        /* Responsive adjustments for modal */
        @media (max-width: 768px) {
            #eventModal .modal-content,
            #editEventModal .modal-content,
            #addEventModal .modal-content {
                width: 95%;
                margin: 10px auto;
                padding: 20px;
            }

            .form-actions {
                flex-direction: column;
            }

            .btn-save,
            .btn-cancel {
                width: 100%;
            }
        }
        
        .event-container {
            position: relative;
            max-height: 400px;
            overflow-y: auto;
            border: 1px solid #dee2e6;
            border-radius: 4px;
        }

        .event-container table {
            width: 100%;
            border-collapse: collapse;
        }

        .event-container thead {
            background-color: #f8f9fa;
        }

        .event-container th {
            padding: 12px;
            text-align: left;
            background-color: #f8f9fa;
            border-bottom: 2px solid #dee2e6;
        }

        .event-container td {
            padding: 12px;
            border-bottom: 1px solid #dee2e6;
        }

        .event-container tbody {
            display: block;
            overflow-y: auto;
            max-height: 350px;
        }

        .event-container thead, 
        .event-container tbody tr {
            display: table;
            width: 100%;
            table-layout: fixed;
        }
    </style>
</head>
<body>
    <header>
            <nav>
                <div class="navbar_top">
                    <p>The official website of Valenzuela City Library (ValACE)</p>
                    <div>
                        <p>Check our social media accounts:</p>
                        <a href="https://www.facebook.com/ValenzuelaCityLibraryValACE">
                            <i class="fa-brands fa-facebook-f"></i>
                        </a>
                        <a href="https://www.instagram.com/valenzuelacitylibrary/">
                            <i class="fa-brands fa-instagram"></i>
                        </a>
                        <a href="https://twitter.com/valcitylibrary">
                            <i class="fa-brands fa-x-twitter"></i>
                        </a>
                    </div>
                </div>
                <div class="navbar_bottom">
                    <img src="images/ValACE_logo.png" alt="">
                    <ul class="nav_links" id="navLinks">
                        <li><a href="index.php">Home</a></li>
                        <li><a href="https://library.valenzuela.gov.ph">OPAC</a></li>
                        <li><a href="programs&services.php">Programs & Services</a></li>
                        <li><a href="facilities.php">Facilities</a></li>
                        <li><a href="about-us.php">About Us</a></li>
                        <li><a href="login.php">Dashboard</a></li>
                    </ul>

                    <div class="hamburger" id="hamburger">
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>
                </div>
            </nav>
    </header>

    <div class="dashboard-container">
        <div class="sidebar">
            <div>
                <div class="user-info">
                    <img src="<?php echo htmlspecialchars($row['vc_profile']); ?>" alt="User Image" id="account-profilepic">
                    <h3 id="account-name"><?php echo htmlspecialchars($row['vc_name']); ?></h3>
                    <p id="account-identity"><?php echo ucfirst($row['vc_role']); ?></p>
                </div>
                <hr>
                <div class="nav-menu">
                    <a href="dashboard-admin-panel-calendar-management.php" class="active"><i class="fa-solid fa-calendar"></i>&nbsp; Calendar of Activities</a>
                    <a href="dashboard-admin-panel-account-management.php"><i class="fa-solid fa-user-group"></i>&nbsp; Manage Accounts</a>
                </div>
            </div>
            <div class="logout">
                <form method="GET" action="">
                    <input type="hidden" name="logout" value="true">
                    <button type="submit" class="logout"><i class="fa-solid fa-right-from-bracket"></i>&nbsp;Logout</button>
                </form>
            </div>
        </div>

        <div class="main-content">
            <h1>CALENDAR OF ACTIVITIES</h1>
            <div class="event-container">
                <table>
                    <thead>
                        <tr>
                            <th>Event ID</th>
                            <th>Event Name</th>
                            <th>Event Date</th>
                            <th class="action_label">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($resultEvents->num_rows > 0): ?>
                            <?php while ($row = $resultEvents->fetch_assoc()): ?>
                                <tbody class="event-row">
                                    <tr>
                                        <td><?= str_pad($row['vc_event_id'], 3, '0', STR_PAD_LEFT) ?></td>
                                        <td><?= htmlspecialchars($row['vc_event_name']) ?></td>
                                        <td><?= htmlspecialchars($row['vc_event_date']) ?></td>
                                        <td class="action_buttons">
                                            <button class="btn btn-view" data-event-id="<?= $row['vc_event_id'] ?>">View</button>
                                            <button class="btn btn-edit">Edit</button>
                                            <button class="btn btn-delete">Delete</button>
                                        </td>
                                    </tr>
                                </tbody>
                                
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="4">No events found.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>

                <button class="add-btn">Add Event</button>
            </div>
        </div>
    </div>

    <!-- Add Modal HTML -->
    <div id="eventModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <h2>Event Details</h2>
            <div id="modalEventList"></div>
        </div>
    </div>

    <!-- Edit Modal HTML -->
    <div id="editEventModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeEditModal()">&times;</span>
            <h2>Edit Event</h2>
            <form id="editEventForm" class="event-form">
                <input type="hidden" id="edit_event_id" name="event_id">
                <div class="form-group">
                    <label for="edit_event_name">Event Name:</label>
                    <input type="text" id="edit_event_name" name="event_name" required>
                </div>
                <div class="form-group">
                    <label for="edit_event_date">Event Date:</label>
                    <input type="date" id="edit_event_date" name="event_date" required>
                </div>
                <div class="form-group">
                    <label for="edit_event_start_time">Start Time:</label>
                    <input type="time" id="edit_event_start_time" name="event_start_time" required>
                </div>
                <div class="form-group">
                    <label for="edit_event_end_time">End Time:</label>
                    <input type="time" id="edit_event_end_time" name="event_end_time" required>
                </div>
                <div class="form-group">
                    <label for="edit_event_poster">Event Poster:</label>
                    <input type="file" id="edit_event_poster" name="event_poster" accept="image/*">
                    <div id="current_poster" class="current-poster">
                        <img id="poster_preview" src="" alt="Current poster" style="max-width: 200px; margin-top: 10px;">
                    </div>
                </div>
                <div class="form-actions">
                    <button type="button" class="btn-cancel" onclick="closeEditModal()">Cancel</button>
                    <button type="submit" class="btn-save">Save Changes</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Add Event Modal HTML -->
    <div id="addEventModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeAddModal()">&times;</span>
            <h2>Add New Event</h2>
            <form id="addEventForm" class="event-form">
                <div class="form-group">
                    <label for="event_name">Event Name:</label>
                    <input type="text" id="event_name" name="event_name" required>
                </div>
                <div class="form-group">
                    <label for="event_date">Event Date:</label>
                    <input type="date" id="event_date" name="event_date" required>
                </div>
                <div class="form-group">
                    <label for="event_start_time">Start Time:</label>
                    <input type="time" id="event_start_time" name="event_start_time" required>
                </div>
                <div class="form-group">
                    <label for="event_end_time">End Time:</label>
                    <input type="time" id="event_end_time" name="event_end_time" required>
                </div>
                <div class="form-group">
                    <label for="event_poster">Event Poster:</label>
                    <input type="file" id="event_poster" name="event_poster" accept="image/*" required>
                    <div id="new_poster_preview" class="current-poster" style="display: none;">
                        <img id="poster_preview_new" src="" alt="Poster preview" style="max-width: 200px; margin-top: 10px;">
                    </div>
                </div>
                <div class="form-actions">
                    <button type="button" class="btn-cancel" onclick="closeAddModal()">Cancel</button>
                    <button type="submit" class="btn-save">Add Event</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Function to format date
        function formatDate(dateString) {
            const date = new Date(dateString);
            return date.toLocaleDateString('en-US', { 
                weekday: 'long', 
                year: 'numeric', 
                month: 'long', 
                day: 'numeric' 
            });
        }

        // Function to format time
        function formatTime(timeString) {
            return new Date(`2000-01-01T${timeString}`).toLocaleTimeString('en-US', {
                hour: 'numeric',
                minute: '2-digit',
                hour12: true
            });
        }

        // Function to close modal
        function closeModal() {
            document.getElementById("eventModal").style.display = "none";
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById("eventModal");
            if (event.target === modal) {
                modal.style.display = "none";
            }
        }

        // Add click event listeners to all view buttons
        document.querySelectorAll('.btn-view').forEach(button => {
            button.addEventListener('click', function() {
                const eventId = this.closest('tr').querySelector('td:first-child').textContent.trim();
                
                // Fetch event details
                fetch(`get_event.php?event_id=${eventId}`)
                    .then(res => res.json())
                    .then(event => {
                        if (event.success === false) {
                            throw new Error(event.message);
                        }
                        const container = document.getElementById("modalEventList");
                        container.innerHTML = `
                            <div class="event-item">
                                <div class="event-poster">
                                    <img src="${event.vc_event_poster}" alt="${event.vc_event_name}">
                                </div>
                                <div class="event-details">
                                    <h4>${event.vc_event_name}</h4>
                                    <p>Date: ${formatDate(event.vc_event_date)}</p>
                                    <p>Time: ${formatTime(event.vc_event_start_time)} - ${formatTime(event.vc_event_end_time)}</p>
                                </div>
                            </div>
                        `;
                        
                        document.getElementById("eventModal").style.display = "block";
                    })
                    .catch(error => {
                        console.error('Error fetching event:', error);
                        document.getElementById("modalEventList").innerHTML = "<p>Error loading event details. Please try again.</p>";
                    });
            });
        });

        // Add click event listeners to all delete buttons
        document.querySelectorAll('.btn-delete').forEach(button => {
            button.addEventListener('click', function() {
                if (confirm('Are you sure you want to delete this event?')) {
                    const eventId = this.closest('tr').querySelector('td:first-child').textContent.trim();
                    
                    // Create form data
                    const formData = new FormData();
                    formData.append('event_id', eventId);
                    
                    // Send delete request
                    fetch('delete_event.php', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            // Remove the row from the table
                            this.closest('tr').remove();
                            alert('Event deleted successfully!');
                        } else {
                            alert('Error deleting event: ' + (data.message || 'Unknown error'));
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Error deleting event. Please try again.');
                    });
                }
            });
        });

        // Function to close edit modal
        function closeEditModal() {
            document.getElementById("editEventModal").style.display = "none";
        }

        // Add click event listeners to all edit buttons
        document.querySelectorAll('.btn-edit').forEach(button => {
            button.addEventListener('click', function() {
                const eventId = this.closest('tr').querySelector('td:first-child').textContent.trim();
                
                // Fetch event details
                fetch(`get_event.php?event_id=${eventId}`)
                    .then(res => res.json())
                    .then(event => {
                        if (event.success === false) {
                            throw new Error(event.message);
                        }
                        // Populate the edit form
                        document.getElementById('edit_event_id').value = event.vc_event_id;
                        document.getElementById('edit_event_name').value = event.vc_event_name;
                        document.getElementById('edit_event_date').value = event.vc_event_date;
                        document.getElementById('edit_event_start_time').value = event.vc_event_start_time;
                        document.getElementById('edit_event_end_time').value = event.vc_event_end_time;
                        
                        // Show current poster if exists
                        if (event.vc_event_poster) {
                            document.getElementById('poster_preview').src = event.vc_event_poster;
                            document.getElementById('current_poster').style.display = 'block';
                        } else {
                            document.getElementById('current_poster').style.display = 'none';
                        }
                        
                        // Show the edit modal
                        document.getElementById("editEventModal").style.display = "block";
                    })
                    .catch(error => {
                        console.error('Error fetching event:', error);
                        alert('Error loading event details. Please try again.');
                    });
            });
        });

        // Preview image before upload
        document.getElementById('edit_event_poster').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('poster_preview').src = e.target.result;
                    document.getElementById('current_poster').style.display = 'block';
                }
                reader.readAsDataURL(file);
            }
        });

        // Handle edit form submission
        document.getElementById('editEventForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            
            fetch('edit_event.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Event updated successfully!');
                    closeEditModal();
                    // Reload the page to show updated data
                    window.location.reload();
                } else {
                    alert('Error updating event: ' + (data.message || 'Unknown error'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error updating event. Please try again.');
            });
        });

        // Close edit modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById("editEventModal");
            if (event.target === modal) {
                modal.style.display = "none";
            }
        }

        // Function to close add modal
        function closeAddModal() {
            document.getElementById("addEventModal").style.display = "none";
            document.getElementById("addEventForm").reset();
            document.getElementById("new_poster_preview").style.display = "none";
        }

        // Add click event listener to Add Event button
        document.querySelector('.add-btn').addEventListener('click', function() {
            document.getElementById("addEventModal").style.display = "block";
        });

        // Preview image before upload for new event
        document.getElementById('event_poster').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('poster_preview_new').src = e.target.result;
                    document.getElementById('new_poster_preview').style.display = 'block';
                }
                reader.readAsDataURL(file);
            }
        });

        // Handle add event form submission
        document.getElementById('addEventForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            
            fetch('add_event.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Event added successfully!');
                    closeAddModal();
                    // Reload the page to show the new event
                    window.location.reload();
                } else {
                    alert('Error adding event: ' + (data.message || 'Unknown error'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error adding event. Please try again.');
            });
        });

        // Close add modal when clicking outside
        window.onclick = function(event) {
            const addModal = document.getElementById("addEventModal");
            if (event.target === addModal) {
                closeAddModal();
            }
        }
    </script>
</body>
</html>