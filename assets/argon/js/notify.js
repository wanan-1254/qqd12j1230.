function notify(a,b,c,d,e,f) {
    $.notify({
        icon: a,
        title: b,
        message: c
    }, {
        element: "body",
        type: d,
        placement: {
            from: e,
            align: f
        },
        template: '<div data-notify="container" class="alert alert-dismissible alert-{0} alert-notify" role="alert"><span class="alert-icon" data-notify="icon"></span> <div class="alert-text"</div> <span class="alert-title" data-notify="title">{1}</span> <span data-notify="message">{2}</span></div><button type="button" class="close" data-notify="dismiss" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>'
    })
}