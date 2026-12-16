$.PC2SP = function () {};
$.PC2SP.prototype.mappings = [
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
$.PC2SP.prototype.isSp = function () {
  if ((navigator.userAgent.indexOf('iPhone') > 0 &&
       navigator.userAgent.indexOf('iPad') == -1) ||
       navigator.userAgent.indexOf('iPod') > 0 ||
       navigator.userAgent.indexOf('Android') > 0) {
    return true;
  } else {
    return false;
  }
}

$.PC2SP.prototype.redirect = function () {
  if (this.isSp() === true) {
    var m = this.mappings;
    for (var i = 0; i < m.length; i++) {
        if (location.pathname == m[i][0]) {
          location.href = location.protocol+"//"+location.hostname+m[i][1];
        }
      console.log(m[i]);
    }
  }
}

var pc2fp = new $.PC2SP();
pc2fp.redirect();