import { generateUniqueString } from './generateUniqueString.js';
import { fetchData } from './Ajax.js';
var host = window.location.hostname;
var port = window.location.port;
var protocol = window.location.protocol;
var dyUrl = protocol + '//' + host + (port ? ':' + port : '');
export const events = (CompanyTmp, callback) => {
    $('.AddCompany').on('click', function () {
        CompanyTmp.push({
            id: generateUniqueString(),
            value: $('#gettingCompany').val()
        })
        callback();
    })
}
export const deleteEvents = (CompanyTmp, callback) => {
    $(document).on('click', '.EventDeleteAction', function () {
        // Obtain the id to delete
        const idToDelete = $(this).data('id');

        // Find the index of the item with the id
        const index = CompanyTmp.findIndex(item => item.id === idToDelete);

        // If the item is found, remove it from the array
        if (index !== -1) {
            CompanyTmp.splice(index, 1);
        }

        // Execute the callback function if necessary
        callback();
    });
}

export const SyncDataCompany = (CompanyTmp, callback) => {
    $(document).on('click','#SyncDataCompany', function () {
        fetchData({
            type: 'GET'
            , url: `${dyUrl}/company/create`
            , data: { data: CompanyTmp }
            , error: function (err) {
                console.error('AJAX request failed:', err);
            }
        }, function (res) {
            callback(res)
        });

    })
}
export const gettingCompanies = (callback) =>{
    fetchData({
        type: 'GET'
        , url: `${dyUrl}/company/get`
        , data: {}
        , error: function (err) {
            console.error('AJAX request failed:', err);
        }
    }, function (res) {
        callback(res)
    });
}
