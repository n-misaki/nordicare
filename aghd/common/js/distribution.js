/*JavaScriptDocument*/



/*Assemble
******************************************/
var browser = checkBrowser();
if (browser == "Sa") {
	//Safari
	document.write("<script type=\"text/javascript\" src=\"/aghd/common/js/jquery.js\"></script>");
	document.write("<script type=\"text/javascript\" src=\"/aghd/common/js/jquery.page-scroller.js\"></script>");
	document.write("<link rel=\"stylesheet\" type=\"text/css\" media=\"all\" href=\"/aghd/common/css/core.css\" />");
	document.write("<link rel=\"stylesheet\" type=\"text/css\" media=\"all\" href=\"/aghd/common/css/core-sa.css\" />");
} else if (browser == "MI") {
	//MacIE
	document.write("<script type=\"text/javascript\" src=\"/aghd/common/js/jquery.js\"></script>");
	document.write("<script type=\"text/javascript\" src=\"/aghd/common/js/jquery.page-scroller.js\"></script>");
	document.write("<link rel=\"stylesheet\" type=\"text/css\" media=\"all\" href=\"/aghd/common/css/core.css\" />");
	document.write("<link rel=\"stylesheet\" type=\"text/css\" media=\"all\" href=\"/aghd/common/css/core-sa.css\" />");
}else if (browser == "FF") {
	//Firefox
	document.write("<script type=\"text/javascript\" src=\"/aghd/common/js/jquery.js\"></script>");
	document.write("<script type=\"text/javascript\" src=\"/aghd/common/js/jquery.page-scroller.js\"></script>");
	document.write("<link rel=\"stylesheet\" type=\"text/css\" media=\"all\" href=\"/aghd/common/css/core.css\" />");
	document.write("<link rel=\"stylesheet\" type=\"text/css\" media=\"all\" href=\"/aghd/common/css/core-ff.css\" />");
} else {
	//WinIE&Other
	document.write("<script type=\"text/javascript\" src=\"/aghd/common/js/jquery.js\"></script>");
	document.write("<script type=\"text/javascript\" src=\"/aghd/common/js/jquery.page-scroller.js\"></script>");
	document.write("<link rel=\"stylesheet\" type=\"text/css\" media=\"all\" href=\"/aghd/common/css/core.css\" />");
	document.write("<link rel=\"stylesheet\" type=\"text/css\" media=\"all\" href=\"/aghd/common/css/core-ie.css\" />");
}