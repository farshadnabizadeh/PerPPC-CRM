import { events } from './components/Events.js';
import { deleteEvents } from './components/Events.js';
import { SyncDataCompany } from './components/Events.js';
import { gettingCompanies } from './components/Events.js';
$(document).ready(function () {
    var host = window.location.hostname;
    var port = window.location.port;
    var protocol = window.location.protocol;
    var dyUrl = protocol + '//' + host + (port ? ':' + port : '');
    var CompanyTmp = [];
    var Counter =0;
    function logCompanyTmp() {
        $('.TableBodyDashboard').empty()
        CompanyTmp.map((item, index) => {
            $('.TableBodyDashboard').append(`
                <tr>
                    <td>${item.id}</td>
                    <td style="text-align:center;">${item.value}</td>
                    <td class="EventDeleteAction" data-id="${item.id}" style="text-align:center;"><img style="cursor:pointer;" width="20" src="${dyUrl}/img/delete.png"/></td>
                </tr>
            `)
        })
    }
    function response(res) {
        console.log(res)
        if (res.status == 'failed') {
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: 'Something went wrong!',
            });

        } else {
            Swal.fire({
                icon: 'success',
                title: 'Your work has been saved',
                showConfirmButton: false,
                timer: 1500
            });
            CompanyTmp.length = 0;
            logCompanyTmp()
            gettingCompanies(refreshCompany)
        }

    }
    function refreshCompany(res){
        $('#CompanyDisplay').empty()
        res.company.map((item,index)=>{
            $('#CompanyDisplay').append(
                `<option>${item.company}</option>
                `
            )
        })
        $('#CompanyRecords').empty()
        res.company.map((item,index)=>{
            $('#CompanyRecords').append(
                `
                <tr>
                    <td>${++Counter}</td>
                    <td>${item.company}</td>
                </tr>
                `
            )
        })
        Counter=0
        console.log(res)
    }
    gettingCompanies(refreshCompany)
    SyncDataCompany(CompanyTmp, response)
    deleteEvents(CompanyTmp, logCompanyTmp)
    events(CompanyTmp, logCompanyTmp)



});
