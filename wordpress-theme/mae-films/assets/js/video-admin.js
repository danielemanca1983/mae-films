/* Media picker for the "Or upload a video file" field on the Video edit screen. */
jQuery(function ($) {
  var frame;
  var $id = $('#mae_video_file'), $name = $('#mae_video_file_name'), $clear = $('#mae_video_file_clear');
  $('#mae_video_file_pick').on('click', function (e) {
    e.preventDefault();
    if (!frame) {
      frame = wp.media({ title: 'Choose a video file', library: { type: 'video' }, button: { text: 'Use this video' }, multiple: false });
      frame.on('select', function () {
        var file = frame.state().get('selection').first().toJSON();
        $id.val(file.id);
        $name.text(file.filename || file.title);
        $clear.prop('hidden', false);
      });
    }
    frame.open();
  });
  $clear.on('click', function (e) {
    e.preventDefault();
    $id.val('');
    $name.text('No file chosen');
    $clear.prop('hidden', true);
  });
});
