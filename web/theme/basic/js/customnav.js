$(function () {

    const defaultHeaderHeight = $("#header_gnb").height();

    $("#gnb_list > .gnb_1dli").mouseover(function (e) {

        let jqThis = $(this);
        let jqHeaderGnb = $("#header_gnb");
        let jqHeaderBlind = $("#header_blind");
        let jqMoveBar = $("#moveBar");
        let moveLeft = (jqThis.width()/2) - (jqMoveBar.width()/2);
		//let maxHeight = (jqThis.find("ul").length > 0) ? jqThis.find("ul")[0].clientHeight : 0;
		maxHeight = 320;
        let headerMaxHeight = maxHeight + defaultHeaderHeight;
        let jqGnbTitle = $("#pull_down_title");
        let jqGnbIcon = $("#pull_icon");

		jqThis.find("a").addClass("active");
        jqGnbTitle.text(jqThis.find("[data-nav-icon]").text());
        jqGnbIcon.attr('src', jqThis.find("span").data("nav-icon"));

        jqMoveBar.stop().animate({
            'left' : jqThis.offset().left + moveLeft
        },500);

        if (maxHeight > 0) {

            jqHeaderGnb.css({
                'max-height' : headerMaxHeight + 'px',
                'transition' : 'max-height 0.3s ease-in'

				
            });

            jqHeaderBlind.css({
                'max-height' : maxHeight + 'px',
                'transition' : 'max-height 0.3s ease-in'
            });
        }

    }).mouseout(function (e) {

        let jqThis = $(this);
        let jqHeaderGnb = $("#header_gnb");
        let jqHeaderBlind = $("#header_blind");
        let jqMoveBar = $("#moveBar");

        jqThis.find("a").removeClass("active");

        jqMoveBar.stop().animate({
            'left' : '-57px'
        },300);

        jqHeaderGnb.css({
            'max-height' : '90px',
            'transition' : 'max-height 0.3s ease-out'

        });

        jqHeaderBlind.css({
            'max-height' : '0',
            'transition' : 'max-height 0.3s ease-out'
        });

    });


    $("#gnb_list > .gnb_1dli").focusin(function (e) {

        let jqThis = $(this);
        let jqHeaderGnb = $("#header_gnb");
        let jqHeaderBlind = $("#header_blind");
        let jqMoveBar = $("#moveBar");
        let moveLeft = (jqThis.width()/2) - (jqMoveBar.width()/2);
		//let maxHeight = (jqThis.find("ul").length > 0) ? jqThis.find("ul")[0].clientHeight : 0;
		maxHeight = 320;
        let headerMaxHeight = maxHeight + defaultHeaderHeight;
        let jqGnbTitle = $("#pull_down_title");
        let jqGnbIcon = $("#pull_icon");

		jqThis.find("a").addClass("active");
        jqGnbTitle.text(jqThis.find("[data-nav-icon]").text());
        jqGnbIcon.attr('src', jqThis.find("span").data("nav-icon"));

        jqMoveBar.stop().animate({
            'left' : jqThis.offset().left + moveLeft
        },500);

        if (maxHeight > 0) {

            jqHeaderGnb.css({
                'max-height' : headerMaxHeight + 'px',
                'transition' : 'max-height 0.3s ease-in'

				
            });

            jqHeaderBlind.css({
                'max-height' : maxHeight + 'px',
                'transition' : 'max-height 0.3s ease-in'
            });
        }

    }).focusout(function (e) {

        let jqThis = $(this);
        let jqHeaderGnb = $("#header_gnb");
        let jqHeaderBlind = $("#header_blind");
        let jqMoveBar = $("#moveBar");

        jqThis.find("a").removeClass("active");

        jqMoveBar.stop().animate({
            'left' : '-57px'
        },300);

        jqHeaderGnb.css({
            'max-height' : '90px',
            'transition' : 'max-height 0.3s ease-out'

        });

        jqHeaderBlind.css({
            'max-height' : '0',
            'transition' : 'max-height 0.3s ease-out'
        });

    });
});

let changeBox= function (th){

    let jqSearchForm = $("#sch_wrap");
    //let jqGnbList = $("#gnb_list");

    if (jqSearchForm.css("display") === 'block') {

        //jqGnbList.fadeOut(700);
        jqSearchForm.fadeOut(700);
        $(th).fadeOut(350, function () {
			$(th).attr('src', '/theme/basic/img/search_btn.png');
            //$(th).attr('src', '/theme/basic/img/search_close_btn.png');
            $(th).fadeIn(350);
        });

    } else {

        //jqGnbList.fadeIn(700);
        jqSearchForm.fadeIn(700);
        $(th).fadeOut(350, function () {
            //$(th).attr('src', '/theme/basic/img/search_btn.png');
			$(th).attr('src', '/theme/basic/img/search_close_btn.png');
            $(th).fadeIn(350);
        });

    }




}

