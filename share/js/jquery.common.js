// redirect mapping from pc to sp.
(function () {

var mappings = [
["/growthcurve/","/sp/growthcurve/"],
["/about/","/sp/about/"],
["/about/grow02.html","/sp/about/grow02.html"],
["/about/grow03.html","/sp/about/grow03.html"],
["/about/grow04.html","/sp/about/grow04.html"],
["/about/sga01.html","/sp/about/sga01.html"],
["/about/sga02.html","/sp/about/sga02.html"],
["/about/turner01.html","/sp/about/turner01.html"],
["/about/turner02.html","/sp/about/turner02.html"],
["/about/turner03.html","/sp/about/turner03.html"],
["/environment/eating.html","/sp/environment/eating.html"],
["/environment/sleep.html","/sp/environment/sleep.html"],
["/environment/exercise.html","/sp/environment/exercise.html"],
["/environment/family.html","/sp/environment/family.html"],
["/treatment/","/sp/treatment/"],
["/treatment/flow02.html","/sp/treatment/flow02.html"],
["/casestudy/","/sp/casestudy/"],
["/casestudy/case1.html","/sp/casestudy/case1.html"],
["/casestudy/case2.html","/sp/casestudy/case2.html"],
["/honobonofriend/index.html","/sp/honobonofriend/index.html"],
["/products/","/sp/products/"],
["/products/flexpro.html","/sp/products/flexpro.html"],
["/products/flexpropenmate.html","/sp/products/flexpropenmate.html"],
["/products/nordipen.html","/sp/products/nordipen.html"],
["/products/nordipenmate.html","/sp/products/nordipenmate.html"],
["/sitepolicy.html","/sp/sitepolicy.html"],
["/termsofuse.html","/sp/termsofuse.html"],
["/privacypolicy.html","/sp/privacypolicy.html"],
["/sitemap.html","/sp/sitemap.html"],
["/contact.html","/sp/contact.html"],
["/medicalexpense/research.html","/sp/medicalexpense/research.html"],
["/medicalexpense/aid.html","/sp/medicalexpense/aid.html"],
["/medicalexpense/aid_other.html","/sp/medicalexpense/aid_other.html"],
["/learn/index.html","/sp/learn/index.html"],
["/learn/characters.html","/sp/learn/characters.html"],
["/learn/memo_dl.html","/sp/learn/memo_dl.html"]
];

var isSp = function () {
  if ((navigator.userAgent.indexOf('iPhone') > 0 &&
       navigator.userAgent.indexOf('iPad') == -1) ||
       navigator.userAgent.indexOf('iPod') > 0 ||
       navigator.userAgent.indexOf('Android') > 0) {
    return true;
  } else {
    return false;
  }
}

var redirect2sp = function () {
  for (var i = 0; i < mappings.length; i++) {
    if (location.pathname == mappings[i][0]) {
      location.href = location.protocol+"//"+location.hostname+mappings[i][1];
    }
  }
  return;
}

if (isSp() === true) {redirect2sp();}

})();

(function($){

	$(function(){
		$.commonFunc.rollover();
		$.commonFunc.fadeimg();
		$.commonFunc.navimenu();
	});

	$.commonFunc = {

		//rollover
		rollover : function(options){
			var c = $.extend({
				selector:'.rollover',
				postfix: '_on'
			}, options);
			var image_cache = new Object();
			$(c.selector).each(function(i){
				var imgsrc = this.src;
				var dot = this.src.lastIndexOf(".");
				var imgsrc_on = this.src.substr(0, dot) + c.postfix + this.src.substr(dot, 4);
				image_cache[this.src] = new Image();
				image_cache[this.src].src = imgsrc_on;
				$(this).hover(
					function(){ this.src = imgsrc_on;},
					function(){ this.src = imgsrc;}
				);
			});
		},

		//fade
		fadeimg : function(options){
			var c = $.extend({
				selector:'.fade',
				active:'.active',
				opacity:'0.6'
			}, options);
			$(c.active).fadeTo(0, c.opacity);
			$(c.selector).live('mouseover',
				function(){$(this).dequeue().fadeTo(50, c.opacity);}
			);
			$(c.selector).live('mouseout',
				function(){$(this).dequeue().fadeTo(50, 1);}
			);
		},

		//navi
		navimenu : function(options){
			$("#navi a.naviMenu").click(function (e) {
				e.preventDefault();
		    });
			$("#navi .naviMenu").click(function () {
				$(".naviMenuArea").hide();
		        $(this).next(".naviMenuArea").show();
		    });
			$(".naviMenuArea").hover(
				 function () {
				    $(this).show();
				  },
				function () {
				    $(this).hide();
				}
			);
		    var c = $.extend({
				postfix: '_ac'
			}, options);
			var image_cache = new Object();
			$("#navi .naviMenu img.rollover").each(function(i){
				var imgsrc = this.src;
				var dot = this.src.lastIndexOf(".");
				var imgsrc_on = this.src.substr(0, dot) + c.postfix + this.src.substr(dot, 4);
				image_cache[this.src] = new Image();
				image_cache[this.src].src = imgsrc_on;
				$(this).hover(
					function(){ this.src = imgsrc_on;},
					function(){ this.src = imgsrc;}
				);
			});
		}

	}

})(jQuery);





