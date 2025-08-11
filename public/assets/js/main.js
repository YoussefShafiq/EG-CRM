

// open any popup

$(document).on('click', '.open-popup', function() {
    const target = $(this).data('popup');
    $('#'+target).fadeIn(300)

})

// clost popup

document.getElementById('closeChangePass').addEventListener('click', function () {
    $('#changePassForm').fadeOut(300)
})

document.getElementById('closeNotes').addEventListener('click', function () {
    $('#notesForm').fadeOut(300)
})

// sync links

$('.pageLink').on('click', function () {
    $('.pageLink').removeClass('active')
    $(this).addClass('active')
})


// darkmode
document.getElementById('darkmodebtn').addEventListener('click', function () {
    $('body').toggleClass('dark');
});

// nav toggle
document.getElementById('sidebarToggle').addEventListener('click', function () {
    togglesidenav()
});

function togglesidenav() {
    var sidenav = document.getElementById('sidenav');
    if (sidenav.style.width === '200px') {
        sidenav.style.width = '0';
    } else {
        sidenav.style.width = '200px';
    }
}

// profile analysis

const weeklyLabels = ['2024-W27', '2024-W28', '2024-W29', '2024-W30', '2024-W31', '2024-W32', '2024-W33', '2024-W34'];
const weeklyCounts = [10, 15, 8, 20, 25, 18, 12, 22];
const monthlyLabels = ['2024-01', '2024-02', '2024-03', '2024-04', '2024-05', '2024-06'];
const monthlyCounts = [40, 45, 60, 50, 55, 70];

// Create weekly chart
const ctxWeekly = document.getElementById('weeklyChart').getContext('2d');
const weeklyChart = new Chart(ctxWeekly, {
    type: 'bar',
    data: {
        labels: weeklyLabels,
        datasets: [{
            label: 'Leads Per Week',
            data: weeklyCounts,
            backgroundColor: 'rgba(75, 192, 192, 0.2)',
            borderColor: 'rgba(75, 192, 192, 1)',
            borderWidth: 1
        }]
    },
    options: {
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});

// Create monthly chart
const ctxMonthly = document.getElementById('monthlyChart').getContext('2d');
const monthlyChart = new Chart(ctxMonthly, {
    type: 'bar',
    data: {
        labels: monthlyLabels,
        datasets: [{
            label: 'Leads Per Month',
            data: monthlyCounts,
            backgroundColor: 'rgba(153, 102, 255, 0.2)',
            borderColor: 'rgba(153, 102, 255, 1)',
            borderWidth: 1
        }]
    },
    options: {
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});


// expand lead

$(document).on('click', '.acc-head', function () {
    $('.acc-body').not($(this).next()).slideUp(400);
    $(this).next().slideToggle(400);
});



// sidebar

$('.pageLink').on('click', async function () {
    $('.page').addClass('d-none')
    $(`#${this.getAttribute('to')}`).removeClass('d-none')
    if ($('#sidebarToggle').css("display") == 'block') {
        togglesidenav()
    }

    let a_value = $(this).data("value");
    updateUrlParameter(a_value);

})


// update url 

function updateUrlParameter(param) {
    var url = new URL(window.location.href);
    url.searchParams.set('section', param);
    window.history.replaceState({}, '', url);
}

function showSection() {
    var sectionParam = new URLSearchParams(window.location.search).get('section');
    if (sectionParam) {
        $(".page").addClass("d-none");
        $("#" + sectionParam).removeClass("d-none").fadeIn();
        updateNavigation(sectionParam);
    } else {
        $(".page").addClass("d-none");
        $(".page#profilePage").removeClass("d-none");
        updateNavigation("profilePage");
    }
}

function updateNavigation(section) {
    $(".pageLink").removeClass("active");
    $(".pageLink[data-value='" + section + "']").addClass("active");
}

showSection()


// copy text

$(document).on('click', '.copy-text', function () {

    const text = this.innerText;
    navigator.clipboard.writeText(text).then(function () {
        displayMessage("Text Copied To Clipboard.", 'success')
    });

})

// display flash MSG
function displayMessage(message, status) {
    if (status == 'success') {
        $("#copied").css('background-color', 'rgb(43 211 33 / 73%)')
    } else {
        $("#copied").css('background-color', 'rgb(255 0 0 / 62%) ')
    }
    $("#copied").text(message)
    $('#copied').addClass('shown')
    setTimeout(() => {
        $('#copied').removeClass('shown')

    }, 4000);
}


document.addEventListener('DOMContentLoaded', () => {

    //  filter to show my leads 

    const leadFilterToggle = document.getElementById('myLeadsToggle');
    const leadsContainer = document.getElementById('allleads');
    const leads = leadsContainer.getElementsByClassName('lead');
    leadFilterToggle.addEventListener('change', () => {
        const showMyLeadsOnly = leadFilterToggle.checked; 
        

        Array.from(leads).forEach(lead => {
            const assignedTo = lead.getAttribute('data-assigned-to'); 
            if (showMyLeadsOnly) {
                if (assignedTo == currentUserId) {
                    lead.style.display = '';
                } else {
                    lead.style.display = 'none';
                }
            } else {
                lead.style.display = ''; 
            }
        });
    });

    // filter by color

    $('#filters-container .color-filter').on('click', function() {
        $(this).toggleClass('filtered').siblings().removeClass('filtered');
        
        const hasFilteredClass = $('#filters-container .color-filter.filtered').length > 0;
    
        if (hasFilteredClass) {
            const filterColor = $('#filters-container .color-filter.filtered').attr('data-filter');
            
            Array.from(leads).forEach(lead => {
                const leadColor = lead.getAttribute('data-filter-color'); 
                if (filterColor === leadColor) {
                    lead.style.display = '';
                } else {
                    lead.style.display = 'none';
                }
            });
        } else {
            Array.from(leads).forEach(lead => {
                lead.style.display = '';
            });
        }

        $('#myLeadsToggle').prop('checked', false);
    });

    // search

    leadFilterInput.addEventListener('input', () => {
        const filterValue = leadFilterInput.value.toLowerCase();

        Array.from(leads).forEach(lead => {
            const leadIDElement = lead.querySelector('.leadID');
            const leadID = leadIDElement.textContent.replace('Lead ID:', '').trim().toLowerCase();
            if (leadID.includes(filterValue)) {
                lead.style.display = '';
            } else {
                lead.style.display = 'none';
            }
        });
    });


});



// ========= Real-time =======


// pusher
const pusher = new Pusher('db4d11b99d8d8af803cb', {
    cluster: 'eu'
});

const channel = pusher.subscribe('leads');

channel.bind('lead-updated', function(data) {
    console.log("Received data from Pusher:", data);
    updateLeadInDOM(data.lead);
});

channel.bind('new-lead', function(data) {
    console.log("Received new lead from Pusher:", data.lead);
    updateLeadInDOM(data.lead);
    filterMyLeads();
});

channel.bind('new-note', function(data) {
    console.log("Received new note from Pusher:", data.note);
});



// to check if agent checked on (my leads only after any new lead added)

function filterMyLeads() {
    const leadFilterToggle = document.getElementById('myLeadsToggle');
    const leadsContainer = document.getElementById('allleads');

    const showMyLeadsOnly = leadFilterToggle.checked; // Check if toggle is on
    const leads = leadsContainer.getElementsByClassName('lead');

    Array.from(leads).forEach(lead => {
        const assignedTo = lead.getAttribute('data-assigned-to'); // Use data attribute
        if (showMyLeadsOnly) {
            if (assignedTo === currentUserId) {
                lead.style.display = '';
            } else {
                lead.style.display = 'none';
            }
        } else {
            lead.style.display = ''; // Show all leads when toggle is off
        }
    });
}

// fetch all leads at the beginning

function fetchLeads() {
    fetch('../src/fetch_leads.php')
        .then(response => response.json())
        .then(data => {
            data.forEach(lead => {
                updateLeadInDOM(lead);
            });
        })
        .catch(error => console.error('Error fetching leads:', error));
}

// claim and unclaim buttons

document.addEventListener('click', function (event) {

    // claim lead btn
    if (event.target.matches('.claim')) {
        const leadId = event.target.getAttribute('data-lead-id');
        claimLead(leadId);
    }

    // unclaim lead btn
    if (event.target.matches('.unclaim')) {
        const leadId = event.target.getAttribute('data-lead-id');
        unclaimLead(leadId);
    }

    // fetch and add notes
    if (event.target.matches('.openNotesbtn')) {
        const leadId = event.target.getAttribute('data-lead-id');
        document.querySelector('#addNoteBtn').setAttribute('data-lead-id', leadId);
        document.getElementById('notesForm').style.display = 'block';
        fetchNotesForLead(leadId);
    }


});

// render the lead to html

function renderLead(lead) {

    let leadClass = '';
    let buttons = '';
    let waitingDurationHTML = '';

    if (!lead.assigned_to) {
        leadClass = 'lead';
        buttons = `<a class="claim btn btn-primary" data-lead-id="${lead.id}" href="tel:${lead.Shipper_Phone_1}">${lead.Shipper_Phone_1}</a>`;
    } else if (lead.assigned_to == currentUserId) {
        leadClass = 'lead claimed-by-user';
        buttons = `<button class="unclaim btn btn-danger" data-lead-id="${lead.id}">Unclaim</button>`;
    } else {
        leadClass = 'lead claimed-by-other';
        buttons = `<button class="disabled btn btn-danger" disabled>Claimed</button>`;
    }

    // Calculate waiting duration only if the lead is claimed
    if (lead.assigned_to) {
        const createdAt = new Date(lead.created_at);
        const updatedAt = new Date(lead.updated_at);
        const duration = calculateDuration(createdAt, updatedAt);
        waitingDurationHTML = `
            <div class="waitingDuration py-1 px-2 bg-danger text-light rounded-2">
                ${duration}
            </div>
        `;
    }

    return `
        <div class="${leadClass}" id="lead-${lead.id}" data-assigned-to="${lead.assigned_to}" data-lead-id=${lead.id} data-filter-color="${lead.filter}">
            <div class="leadData pt-0 row" style="background-color:${lead.filter} !important;">
                <div class="col-md-6 d-flex flex-column justify-content-between">
                    <div class="row">
                        <div class="leftside col-md-6 p-3">
                            <div class="d-flex flex-column justify-content-center align-items-start fs-6">
                                <div class="leadID px-4 py-1 bg-primary rounded-2 text-light mb-2">
                                    Lead ID:${lead.id}
                                </div>
                                <div class="leadDateTime mb-2">
                                    ${lead.created_at}
                                </div>
                                ${waitingDurationHTML}
                            </div>
                        </div>
                        <div class="rightside col-md-6 p-3">
                            <div class="ms-auto text-end mb-3">
                                <button class="btn btn-warning openNotesbtn open-popup" data-lead-id="${lead.id}" data-popup="notesForm">notes</button>
                            </div>
                            <div class="d-flex flex-wrap justify-content-end gap-2">
                                <div class="price1 bg-primary py-1 px-2 text-center text-light rounded-2">
                                    ${lead.Transport_Price} $
                                </div>
                                <div
                                    class="price2 bg-primary py-1 px-2 opacity-50 text-center text-light rounded-2">
                                    ${lead.Transport_Carrier_Pay} $
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row justify-content-between">
                        <div class="col-md-6">
                            <button class="btn btn-primary">25</button>
                            <button class="btn btn-primary">50</button>
                            <button class="btn btn-primary">75</button>
                            <button class="btn btn-primary">100</button>
                        </div>
                        <div class="col-md-6 d-flex justify-content-end gap-1">
                            <div style="width: 30px;height: 30px;background-color: #14d614;  cursor:pointer;" data-filter="#9ee89cde" class="rounded color-filter"> </div>
                            <div style="width: 30px;height: 30px;background-color: #48dfff;  cursor:pointer;" data-filter="#9ccfda" class="rounded color-filter"> </div>
                            <div style="width: 30px;height: 30px;background-color: #e88cff;  cursor:pointer;" data-filter="#ec9fffa6" class="rounded color-filter"> </div>
                            <div style="width: 30px;height: 30px;background-color: #ff8c8c;  cursor:pointer;" data-filter="#ffb0b0d6" class="rounded color-filter"> </div>
                            <div style="width: 30px;height: 30px;background-color: #ffd88c;  cursor:pointer;" data-filter="#c1ac84" class="rounded color-filter"> </div>
                        </div>
                    </div>
                    <div class="row">   
                        <div class="col-md-6">
                            <button class="btn btn-primary">SMS</button>
                            <button class="btn btn-primary">Email</button>
                        </div>
                        <div class="col-md-6 d-flex justify-content-end gap-1">
                            ${buttons}
                        </div>
                    </div>
                    <div class="row gap-2 py-2"> 
                        <div class="pb-2">
                            from <span class="text-primary">${lead.Transport_Origin_City}</span> to <span class="text-primary">${lead.Transport_Destination_City}</span> 
                        </div>
                    </div>
                </div>
                <div class="map col-md-6" style="height: 300px;"></div>
            </div>
            <div class="leadmoreData">
                <div class="acc-head defaultsec">
                    <div class="d-flex flex-column align-items-center w-100">
                        <div class="d-flex justify-content-between w-100 px-2 text-dark">
                            <div>Mileage: ${lead.Mileage}</div>

                        </div>
                        <i class="fa-solid fa-caret-down"></i>
                    </div>
                </div>
                <div class="acc-body text-dark">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="d-flex flex-column">
                                <div class="d-flex flex-column">
                                    <div class="label">Name:</div>
                                    <p class="mb-1 copy-text">${lead.Shipper_First_Name}</p>
                                </div>
                                <div class="d-flex flex-column">
                                    <div class="label">Email:</div>
                                    <p class="mb-1 copy-text">${lead.Shipper_Email}</p>
                                </div>
                                <div class="d-flex flex-column">
                                    <div class="label">Phone:</div>
                                    <p class="mb-1 copy-text">${lead.Shipper_Phone_1}</p>
                                </div>
                                <div class="d-flex flex-column">
                                    <div class="label">Last update:</div>
                                    <p class="mb-1 copy-text">${lead.Transport_Available_Date}</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="d-flex flex-column">
                                <div class="d-flex flex-column">
                                    <a class="mb-1 fw-bold"
                                        href="https://www.google.com/search?tbm=isch&q=${lead.Transport_Vehicles_v_make} ${lead.Transport_Vehicles_v_model} ${lead.Transport_Vehicles_v_year}"
                                        target="_blank">Vehicle:</a>
                                    <p class="mb-1 copy-text">${lead.Transport_Vehicles_v_make}</p>
                                </div>
                                <div class="d-flex flex-column">
                                    <div class="label">Condition:</div>
                                    <p class="mb-1 copy-text">${lead.Transport_Vehicles_v_year}</p>
                                </div>
                                <div class="d-flex flex-column">
                                    <div class="label">Size:</div>
                                    <p class="mb-1 copy-text">${lead.Transport_Vehicles_v_model}</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4" style="direction: rtl; ">
                            <div class="d-flex flex-column">
                                <div class="d-flex flex-column">
                                    <div class="label">:From</div>
                                    <p class="mb-1 copy-text">${lead.Transport_Origin_City}</p>
                                </div>
                                <div class="d-flex flex-column">
                                    <div class="label">:To</div>
                                    <p class="mb-1 copy-text">${lead.Transport_Destination_City}</p>
                                </div>
                                <div class="d-flex flex-column">
                                    <div class="label">:Move Date</div>
                                    <p class="mb-1 copy-text">${lead.Transport_Delivery_Date}</p>
                                </div>
                                <div class="d-flex flex-column">
                                    <div class="label">:Provider</div>
                                    <p class="mb-1 copy-text">${lead.UserName}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    `;
};

// calc duration
function calculateDuration(start, end) {
    const diffInMilliseconds = end - start;

    const hours = Math.floor(diffInMilliseconds / (1000 * 60 * 60));
    const minutes = Math.floor((diffInMilliseconds % (1000 * 60 * 60)) / (1000 * 60));
    const seconds = Math.floor((diffInMilliseconds % (1000 * 60)) / 1000);

    return `${hours.toString().padStart(2, '0')}:${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
}

// show loaading spinner
function showOverlay(show) {
    document.getElementById('overlay').style.display = show ? 'grid' : 'none';
}

// claim lead
function claimLead(leadId) {
    showOverlay(true);
    fetch('../src/claim_lead.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                lead_id: leadId
            })
        })
        .then(response => response.json())
        .then(data => {
            showOverlay(false);
            displayMessage("Lead Claimed", data.status);
            if (data.status === 'success') {
                // Successfully claimed, Pusher will handle the real-time update
            }
        })
        .catch(error => {
            showOverlay(false);
            displayMessage("Cannot Claim Lead.", data.status);
        });
}

// unclaim lead
function unclaimLead(leadId) {
    showOverlay(true);
    fetch('../src/unclaim_lead.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                lead_id: leadId
            })
        })
        .then(response => response.json())
        .then(data => {
            showOverlay(false);
            displayMessage("Lead UnClaimed", data.status);
            filterMyLeads();
            if (data.status === 'success') {
                // Successfully unclaimed, Pusher will handle the real-time update
            }
        })
        .catch(error => {
            showOverlay(false);
            displayMessage("Cannot UnClaim Lead.", data.status);
        });
}

// unclaim lead
function updateLeadInDOM(lead) {
    const leadHtml = renderLead(lead);
    const existingLead = document.getElementById(`lead-${lead.id}`);
    if (existingLead) {
        existingLead.outerHTML = leadHtml;
    } else {
        document.getElementById('allleads').insertAdjacentHTML('afterbegin', leadHtml);
    }
}

fetchLeads();

// ===== notes ======

// fetch note per lead

function fetchNotesForLead(leadId) {
    fetch(`../src/fetch_notes.php?lead_id=${leadId}`)
        .then(response => response.json())
        .then(data => {
            displayNotes(data);
        })
        .catch(error => console.error('Error fetching notes:', error));
}

// display the fetched notes

function displayNotes(notes) {
    const notesContainer = document.getElementById('allnotes');
    notesContainer.innerHTML = ''; // Clear existing notes

    if (notes.length === 0) {
        notesContainer.innerHTML = '<p class="text-center">No notes available.</p>';
    } else {
        notes.forEach(note => {
            const noteHtml = `
                <div class="note bg-primary bg-opacity-50 rounded-3 p-3 mb-2">
                    <p>${note.note}</p>
                    <hr style="margin-block:0px">
                    <div class="noteFooter text-dark">
                        <span>${note.email}</span>, <span>${note.created_at}</span>
                    </div>
                </div>
            `;
            notesContainer.insertAdjacentHTML('beforeend', noteHtml);
        });
    }
    document.getElementById('notesForm').style.display = 'block'; // Show the notes form
}

// add note 

document.addEventListener('DOMContentLoaded', () => {
    const addNoteBtn = document.getElementById('addNoteBtn');
    const noteInput = document.getElementById('noteInput');
    const notesContainer = document.getElementById('allnotes');

    const addNote = () => {
        const leadId = addNoteBtn.getAttribute('data-lead-id');
        const note = noteInput.value.trim();

        if (note) {
            fetch('../src/add_note.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    lead_id: leadId,
                    note: note,
                    user_id: currentUserId
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {

                    displayMessage("Note Added Successfully", data.status);

                    const newNote = data.new_note; 

                    const noteHTML = `
                        <div class="note bg-primary bg-opacity-50 rounded-3 p-3 mb-2">
                            <p>${newNote.note}</p>
                            <hr style="margin-block:0px">
                            <div class="noteFooter text-dark">
                                <span>${newNote.email}</span>, <span>${newNote.timestamp}</span>
                            </div>
                        </div>
                    `;

                    notesContainer.insertAdjacentHTML('afterbegin', noteHTML);

                    noteInput.value = '';
                } else {
                    // Handle error
                    console.error("Error adding note:", data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
            });
        } else {
            displayMessage("Note Cannot Be Empty.", 'error');
        }
    
    };

    addNoteBtn.addEventListener('click', addNote);
    noteInput.addEventListener('keypress', (event) => {
        if (event.key === 'Enter') {
            addNote();
        }
    });
    
});



// ===== filter 

document.addEventListener('DOMContentLoaded', () => {
    const leadsContainer = document.getElementById('allleads');

    // Handle color filter click on the lead
    leadsContainer.addEventListener('click', (event) => {
        if (event.target.matches('.lead .color-filter')) {
            const leadId = event.target.closest('.lead').getAttribute('data-lead-id');
            const color = event.target.getAttribute('data-filter');
            handleColorFilter(leadId, color);
        }
    });


    // Function to add/remove color filter
    function handleColorFilter(leadId, color) {
        fetch('../src/update_filter.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                user_id: currentUserId,
                lead_id: leadId,
                filter: color
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                updateLeadInDOM(data.lead);
                
            } else {
                console.error("Error updating filter:", data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
        });
    }

    
});