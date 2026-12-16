/*JavaScriptDocument*/



/*Assemble
******************************************/
var browser = checkBrowser();
if (browser == "Sa") {
	//Safari
} else if (browser == "MI") {
	//MacIE
}else if (browser == "FF") {
	//Firefox
	document.write("<link rel=\"stylesheet\" type=\"text/css\" media=\"all\" href=\"/aghd/css/index-ff.css\" />");
} else {
	//WinIE&Other
	document.write("<link rel=\"stylesheet\" type=\"text/css\" media=\"all\" href=\"/aghd/css/index-ie.css\" />");
}