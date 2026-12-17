function save_new_order(type, ids_list)
{
    fetch(`/api/order/` + type,
    {
        method: 'PATCH',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            ids_list: ids_list
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showSuccess('The new order saved')
        } else {
            showError(data.error);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showError('Connection error');
    })
    .finally(() => {
        document.getElementById('run-details-loader').style.display = 'none';
        document.getElementById('run-details-content').style.display = 'block';
    });
}


function get_verbose_duration(seconds) {
    let text = '';

    if (seconds < 60) {
        text = seconds + 's';
    } else if (seconds < 3600) {
        const min = Math.floor(seconds / 60);
        const sec = seconds - min * 60;
        text = min + 'm ' + sec + 's';
    } else if (seconds < 3600 * 24) {
        const hour = Math.floor(seconds / 3600);
        const min = Math.round((seconds - hour * 3600) / 60);
        text = hour + 'h ' + min + 'm';
    } else {
        const day = Math.floor(seconds / (3600 * 24));
        const hour = Math.round((seconds - day * (3600 * 24)) / 3600);
        text = day + 'd ' + hour + 'h';
    }

    return text;
}


function update_age_badges() {
    document.querySelectorAll('.age-badge').forEach(el => {
        let seconds = parseInt(el.getAttribute('data-finish-time'));
        if (seconds) {
            el.textContent = get_verbose_duration(Math.floor(Date.now()/1000) - seconds);
        }
    });
}
setInterval(update_age_badges, 60000);


// moving sections
const tablesContainer = document.getElementById('tables-container');
if (tablesContainer !== null) {
    Sortable.create(tablesContainer, {
        animation: 150,
        handle: '.table-wrapper .section-grip',
        ghostClass: 'sortable-ghost',
        onEnd: function (evt) {
            const parentFromItem = evt.item.parentElement;
            var new_order_ids = [];

            for (const row of parentFromItem.children) {
                new_order_ids.push(row.getAttribute('data-section-id'))
            }

            save_new_order('sections', new_order_ids);
        }
    });
}

// moving run
document.querySelectorAll('.sortable-rows').forEach(tbody => {
    Sortable.create(tbody, {
        animation: 150,
        handle: '.run-grip',
        ghostClass: 'sortable-ghost',
        onEnd: function (evt) {
            const parentFromItem = evt.item.parentElement;
            var new_order_ids = [];

            for (const row of parentFromItem.children) {
                var run_id = row.getAttribute('data-run-id');
                new_order_ids.push(run_id)

                if (document.getElementById('run_progress_tr_' + run_id)) {
                    var progress_row = document.getElementById('run_progress_tr_' + run_id);
                    row.after(progress_row);
                }
            }

            save_new_order('runs', new_order_ids);
        }
    });
});