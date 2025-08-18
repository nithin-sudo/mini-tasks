$(document).ready(function(){
    $('#projectForm').on('submit', function(e){
        e.preventDefault();

        $.ajax({
            url: projectStoreRoute,
            method: "POST",
            data: {
                name: $('#projectName').val(),
                _token: csrfToken
            },
            success: function(response)  {
                $('#projectName').val('');
                $('#addProjectModal').modal('hide');

                if(response.status === 'success'){
                    Swal.fire({
                        icon: 'success',
                        title: 'Project added',
                        text: response.message,
                        timer: 1500,
                        showConfirmButton: false
                    }).then(function(){
                        location.reload();
                    });
                }
                else{
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: response.message
                    });
                }  
            },
            error: function(){
                Swal.fire('Error', 'Failed to Add Project', 'error');
            }
        });
    });

    $('#taskForm').on('submit', function(e){
        e.preventDefault();

        $.ajax({
            url: TaskStoreroute,
            method: "POST",
            data: {
                name: $('#taskName').val(),
                project_id: $('#taskProject').val(),
                _token: csrfToken
            },
            success:function(response){
                if(response.status === 'success'){
                    Swal.fire({
                        icon: 'success',
                        title: 'Task added',
                        text: response.message,
                        timer: 1500,
                        showConfirmButton: false
                    }).then(function(){
                        location.reload();
                    });
                }
                else{
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: response.message
                    });
                }
            },
            error: function(){
                Swal.fire('Error', 'Failed to Add task', 'error');
            }
        })
    })

});



$(document).on('click', '.btn-delete', function(e){
    e.preventDefault();
    let taskId = $(this).data('id');

    Swal.fire({
        title: 'Are you sure?',
        text: "This task will be deleted permanently",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, delete it'
    }).then((result => {
        if(result.isConfirmed) {
            $.ajax({
                url: '/tasks/' + taskId ,
                method: "DELETE",
                data: {
                    _token: csrfToken
                },
                success: function(response){
                    if(response.status === 'success'){
                        Swal.fire({
                            icon: 'success',
                            title: 'Deleted',
                            text: response.message,
                            timer: 1000,
                            showConfirmButton: false
                        }).then(function(){
                            location.reload();
                        });
                    } else {
                        Swal.fire('Error', response.message, 'error');
                    }
                },
                error: function(){
                    Swal.fire('Error', 'Failed to delete task', 'error');
                }
            })
        }
    }));
});


$(document).on('click', '.btn-edit', function(e){
    let id = $(this).data('id');
    let name = $(this).data('name');

    $('#editTaskId').val(id);
    $('#editTaskName').val(name);
});




$('#editTaskForm').on('submit', function(e){
    e.preventDefault();

    let id = $('#editTaskId').val();
    let name = $('#editTaskName').val();

    $.ajax({
        url: "/tasks/" + id,
        method: "PUT",
        data: {
            _token: csrfToken,
            name: name
        },
        success: function (response) {
            if (response.status === 'success') {
                Swal.fire({
                    icon: 'success',
                    title: 'Updated!',
                    text: response.message,
                    timer: 1000,
                    showConfirmButton: false
                }).then(function(){
                    location.reload();
                });
            } else {
                Swal.fire('Error', response.message, 'error');
            }
        },
        error: function () {
            Swal.fire('Error', 'Failed to update task', 'error');
        }
    });
})



$('#projectDropdown').on('change', function(){
    let projectId = $(this).val();

    $.ajax({
        url: '/projects/' + projectId +'/tasks',
        method: 'GET',
        success: function(tasks) {
            renderTasks(tasks);
        }
    });
});



function renderTasks(tasks){
    let html = '';

    if(tasks.length == 0){
        html = '<p class="empty-text">No tasks for this project.</p>';
    }else {
        tasks.forEach(task => {
            html += `
                <div class="task-row" data-id = "${task.id}">
                    <span class="drag-handle"><i class="fa-solid fa-grip-vertical"></i></span>
                    <span class="priority-badge">#${ task.priority }</span>
                    <span class="task-name">${ task.name }</span>
                    <span class="task-created">Created ${ task.formatted_date }</span>
                    <button class="btn-edit" data-id="${task.id}" data-name="${task.name}" data-bs-toggle="modal" data-bs-target="#editTaskModal">Edit</button>
                    <button class="btn-delete" data-id="${task.id}">Delete</button>
                </div>
            `;
        });
    }

    $('#taskListContainer').html(html);
}


$('#taskListContainer').sortable({
    handle: '.drag-handle',
    update: function(event, ui){
        console.log("order");

        let taskIds = [];
        $('#taskListContainer .task-row').each(function(){
            taskIds.push($(this).data('id'));
        });
        console.log(taskIds);

        Swal.fire({
            title: 'Updating Priority',
            alloOutsideClick: false,
            didOpen:() => {
                Swal.showLoading();
            }
        });

        $.ajax({
            url:'/tasks/reorder',
            method: 'POST',
            data:{
                task_ids: taskIds,
                _token: csrfToken
            },
            success: function(response){
                if(response.status === 'success') {
                    //triggers project dropdown and refetches with updated priorities
                    $('#projectDropdown').trigger('change');
                }
                Swal.close();
            }
        });
    }
})