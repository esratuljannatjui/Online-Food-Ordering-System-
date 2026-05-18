function postForm(url, data) {
    return fetch(url, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: new URLSearchParams(data)
    }).then(function (response) {
        return response.json();
    });
}

function showNotice(message) {
    var notice = document.getElementById('assignmentNotice');
    if (!notice) {
        return;
    }

    notice.textContent = message;
    notice.classList.remove('hidden');
}

var onlineToggle = document.getElementById('onlineToggle');
if (onlineToggle) {
    onlineToggle.addEventListener('change', function () {
        postForm('index.php?route=api_toggle_online', {
            is_online: onlineToggle.checked ? 1 : 0
        }).then(function (data) {
            document.getElementById('onlineText').textContent = data.is_online ? 'Online' : 'Offline';
            showNotice(data.message);
        });
    });
}

function checkAssignments() {
    fetch('index.php?route=api_check_assignments')
        .then(function (response) {
            return response.json();
        })
        .then(function (data) {
            var countText = document.getElementById('availableCount');
            if (countText) {
                countText.textContent = data.count;
            }

            if (data.count > 0) {
                showNotice(data.message + ' Available jobs: ' + data.count);
            }
        })
        .catch(function () {});
}

if (document.getElementById('assignmentNotice')) {
    checkAssignments();
    setInterval(checkAssignments, 10000);
}

var statusActions = document.getElementById('statusActions');
if (statusActions) {
    statusActions.addEventListener('click', function (event) {
        if (!event.target.classList.contains('status-button')) {
            return;
        }

        var card = document.querySelector('.detail-card');
        var assignmentId = card.getAttribute('data-assignment-id');
        var nextStatus = event.target.getAttribute('data-next-status');

        postForm('index.php?route=api_update_delivery_status', {
            assignment_id: assignmentId,
            next_status: nextStatus
        }).then(function (data) {
            if (!data.success) {
                showNotice(data.message);
                return;
            }

            document.getElementById('deliveryStatusBadge').textContent = data.label;

            if (nextStatus === 'picked_up') {
                statusActions.innerHTML = '<button type="button" class="status-button" data-next-status="on_the_way">Mark On The Way</button>';
            } else if (nextStatus === 'on_the_way') {
                statusActions.innerHTML = '<button type="button" class="status-button" data-next-status="delivered">Mark Delivered</button>';
            } else {
                statusActions.innerHTML = '<a class="button secondary" href="index.php?route=history">View History</a>';
            }
        });
    });
}

