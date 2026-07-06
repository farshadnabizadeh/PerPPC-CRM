$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});
export const fetchData = (config, successCallback) => {
    $.ajax({
        type: config.type,
        url: config.url,
        data: config.data,
        success: successCallback,
        error: config.error || function (err) {
            console.error('AJAX request failed:', err);
        }
    });
};