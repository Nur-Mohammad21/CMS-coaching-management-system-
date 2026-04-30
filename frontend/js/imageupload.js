// $('.imageInputComplain').on('change',function(event){

//   event.preventDefault();
     
//     let fileUploadPercentage = $('.fileUploadPercentage')

    
//     let fromData = $(this).val();

//     // console.log(fromData);
//     // console.log(fileUploadPercentage);

//     $.ajax({
//       url : '{{ route("profile.edit.file.up") }}',
//       type : 'Get',
//       data : {'fromData' : fromData},
//       dataType : 'json',
//       success : function(result){

//           console.log("===== " + result + " =====");

//       }
//   });



//  })




 
// // function onFileUpload(fromData,fileUploadPercentage,){
         
// //     let url = 'file/up';


// //     let  config = {
// //      headers:{'content-type':'multipart-form/data'},
// //      onUploadProgress: function(progressEvent){
              
// //        let upMB = (progressEvent.loaded/(1024*1024)).toFixed(2);

// //        let upPercn = (progressEvent.loaded*100)/progressEvent.total.toFixed(2);
// //        fileUploadPercentage.html(upPercn+'%');
// //      }
// //     }

 
// //  }