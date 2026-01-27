            </main>
            <!-- Mobile Bottom Nav Spacer -->
            <div class="h-20 md:hidden"></div>
        </div>

        <!-- Edit Post Modal -->
        <div id="editPostModal" class="modal-container hidden fixed inset-0 z-[100] items-center justify-center p-4">
            <div class="modal-overlay absolute inset-0 bg-black/40 backdrop-blur-sm"></div>
            <div class="glass w-full max-w-lg rounded-[2.5rem] shadow-2xl relative z-10 overflow-hidden animate__animated animate__zoomIn animate__faster">
                <div class="px-8 py-6 border-b border-white/30 flex items-center justify-between">
                    <h3 class="text-xl font-bold text-gray-800">Edit Post</h3>
                    <button onclick="closeModal('editPostModal')" class="w-10 h-10 rounded-2xl hover:bg-white/50 flex items-center justify-center text-gray-500 transition-colors">
                        <i class="fa-solid fa-xmark text-xl"></i>
                    </button>
                </div>
                <form action="<?php echo App\Core\Path::url('update_post'); ?>" method="POST" class="p-8">
                    <input type="hidden" name="id" id="editPostId">
                    <textarea name="content" id="editPostContent" rows="5" required
                        class="w-full text-lg bg-white/50 border border-white/30 rounded-2xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:bg-white transition-all duration-300 p-6 resize-none placeholder-gray-400"></textarea>
                    <div class="flex justify-end mt-8 space-x-4">
                        <button type="button" onclick="closeModal('editPostModal')" 
                            class="px-8 py-3 text-gray-600 font-bold rounded-2xl hover:bg-white/50 transition-all duration-300">
                            Cancel
                        </button>
                        <button type="submit" 
                            class="px-10 py-3 bg-primary-500 text-white font-bold rounded-2xl hover:bg-primary-600 transition-all duration-300 shadow-lg shadow-primary-500/30 hover:scale-105 active:scale-95">
                            Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Delete Confirmation Modal -->
        <div id="deletePostModal" class="modal-container hidden fixed inset-0 z-[100] items-center justify-center p-4">
            <div class="modal-overlay absolute inset-0 bg-black/40 backdrop-blur-sm"></div>
            <div class="glass w-full max-w-md rounded-[2.5rem] shadow-2xl relative z-10 overflow-hidden animate__animated animate__zoomIn animate__faster">
                <div class="p-10 text-center">
                    <div class="w-20 h-20 bg-red-50 rounded-[2rem] flex items-center justify-center text-red-500 text-3xl mb-6 mx-auto shadow-inner">
                        <i class="fa-regular fa-trash-can"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-4">Delete Post?</h3>
                    <p class="text-gray-500 mb-10 font-medium">This action cannot be undone. This will permanently delete your post.</p>
                    <div class="flex flex-col space-y-3">
                        <form action="<?php echo App\Core\Path::url('delete_post'); ?>" method="POST">
                            <input type="hidden" name="id" id="deletePostId">
                            <button type="submit" 
                                class="w-full py-4 bg-red-500 text-white font-bold rounded-2xl hover:bg-red-600 transition-all duration-300 shadow-lg shadow-red-500/30 hover:scale-[1.02] active:scale-[0.98]">
                                Delete Post
                            </button>
                        </form>
                        <button type="button" onclick="closeModal('deletePostModal')" 
                            class="w-full py-4 text-gray-600 font-bold rounded-2xl hover:bg-white/50 transition-all duration-300">
                            Cancel
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Edit Comment Modal -->
        <div id="editCommentModal" class="modal-container hidden fixed inset-0 z-[100] items-center justify-center p-4">
            <div class="modal-overlay absolute inset-0 bg-black/40 backdrop-blur-sm"></div>
            <div class="glass w-full max-w-lg rounded-[2.5rem] shadow-2xl relative z-10 overflow-hidden animate__animated animate__zoomIn animate__faster">
                <div class="px-8 py-6 border-b border-white/30 flex items-center justify-between">
                    <h3 class="text-xl font-bold text-gray-800">Edit Comment</h3>
                    <button onclick="closeModal('editCommentModal')" class="w-10 h-10 rounded-2xl hover:bg-white/50 flex items-center justify-center text-gray-500 transition-colors">
                        <i class="fa-solid fa-xmark text-xl"></i>
                    </button>
                </div>
                <form action="<?php echo App\Core\Path::url('update_comment'); ?>" method="POST" class="p-8">
                    <input type="hidden" name="id" id="editCommentId">
                    <textarea name="content" id="editCommentContent" rows="5" required
                        class="w-full text-lg bg-white/50 border border-white/30 rounded-2xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:bg-white transition-all duration-300 p-6 resize-none placeholder-gray-400"></textarea>
                    <div class="flex justify-end mt-8 space-x-4">
                        <button type="button" onclick="closeModal('editCommentModal')" 
                            class="px-8 py-3 text-gray-600 font-bold rounded-2xl hover:bg-white/50 transition-all duration-300">
                            Cancel
                        </button>
                        <button type="submit" 
                            class="px-10 py-3 bg-primary-500 text-white font-bold rounded-2xl hover:bg-primary-600 transition-all duration-300 shadow-lg shadow-primary-500/30 hover:scale-105 active:scale-95">
                            Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Delete Comment Modal -->
        <div id="deleteCommentModal" class="modal-container hidden fixed inset-0 z-[100] items-center justify-center p-4">
            <div class="modal-overlay absolute inset-0 bg-black/40 backdrop-blur-sm"></div>
            <div class="glass w-full max-w-md rounded-[2.5rem] shadow-2xl relative z-10 overflow-hidden animate__animated animate__zoomIn animate__faster">
                <div class="p-10 text-center">
                    <div class="w-20 h-20 bg-red-50 rounded-[2rem] flex items-center justify-center text-red-500 text-3xl mb-6 mx-auto shadow-inner">
                        <i class="fa-regular fa-trash-can"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-4">Delete Comment?</h3>
                    <p class="text-gray-500 mb-10 font-medium">This action cannot be undone.</p>
                    <div class="flex flex-col space-y-3">
                        <form action="<?php echo App\Core\Path::url('delete_comment'); ?>" method="POST">
                            <input type="hidden" name="id" id="deleteCommentId">
                            <button type="submit" 
                                class="w-full py-4 bg-red-500 text-white font-bold rounded-2xl hover:bg-red-600 transition-all duration-300 shadow-lg shadow-red-500/30 hover:scale-[1.02] active:scale-[0.98]">
                                Delete Comment
                            </button>
                        </form>
                        <button type="button" onclick="closeModal('deleteCommentModal')" 
                            class="w-full py-4 text-gray-600 font-bold rounded-2xl hover:bg-white/50 transition-all duration-300">
                            Cancel
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <script src="<?php echo App\Core\Path::url('public/js/index.js'); ?>"></script>
        <script src="<?php echo App\Core\Path::url('public/js/posts.js'); ?>"></script>
    </body>
</html>
