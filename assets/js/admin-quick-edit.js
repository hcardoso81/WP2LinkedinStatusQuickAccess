(function ($) {
    'use strict';

    var originalEdit = inlineEditPost.edit;

    inlineEditPost.edit = function (id) {
        originalEdit.apply(this, arguments);

        var postId = typeof id === 'object' ? parseInt(this.getId(id), 10) : parseInt(id, 10);

        if (!postId) {
            return;
        }

        var $postRow = $('#post-' + postId);
        var $quickEditRow = $('#edit-' + postId);
        var status = 'pending';
        var className = $postRow.attr('class') || '';
        var match = className.match(/(?:^|\s)wplsqa-linkedin-status-([a-z0-9_-]+)(?:\s|$)/);

        if (match && match[1]) {
            status = match[1];
        }

        $quickEditRow.find('select[name="wplsqa_linkedin_status"]').val(status.toString());
    };
})(jQuery);
