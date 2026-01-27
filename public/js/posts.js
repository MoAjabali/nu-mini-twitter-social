/**
 * Post Management JavaScript
 * Handles custom modals for editing and deleting posts and comments
 */

function openEditModal(id, content) {
    const modal = document.getElementById('editPostModal');
    const textarea = document.getElementById('editPostContent');
    const idInput = document.getElementById('editPostId');
    
    idInput.value = id;
    textarea.value = content;
    
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    
    // Focus textarea
    setTimeout(() => textarea.focus(), 100);
}

function openDeleteModal(id) {
    const modal = document.getElementById('deletePostModal');
    const idInput = document.getElementById('deletePostId');
    
    idInput.value = id;
    
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function openEditCommentModal(id, content) {
    const modal = document.getElementById('editCommentModal');
    const textarea = document.getElementById('editCommentContent');
    const idInput = document.getElementById('editCommentId');
    
    idInput.value = id;
    textarea.value = content;
    
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    
    // Focus textarea
    setTimeout(() => textarea.focus(), 100);
}

function openDeleteCommentModal(id) {
    const modal = document.getElementById('deleteCommentModal');
    const idInput = document.getElementById('deleteCommentId');
    
    idInput.value = id;
    
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

// Close modals when clicking outside
window.onclick = function(event) {
    if (event.target.classList.contains('modal-overlay')) {
        event.target.closest('.modal-container').classList.add('hidden');
        event.target.closest('.modal-container').classList.remove('flex');
    }
}
