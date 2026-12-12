{
  /*-----------------------JAR包接口&壁纸接口(可替换)-----------------------*/
    "spider": "./JAR/MS.jar;md5;E08F5332302625DCA2A666891D6740CF",
  "wallpaper": "http://127.0.0.1:9978/proxy?do=wallpaper",
  "logo": "https://pic7.fukit.cn/autoupload/gE6Y0Af2tjXBCNig6CtNDI12_FRYNb81z6UPhMWD8iI/20251224/dJkT/1080X1080/logo.jpg/webp",
  "danmaku": "http://127.0.0.1:9978/proxy?do=danmaku&name={name}&episode={episode}",
  //数据接口====================================网站===============================================
"sites": [
{
    "key": "Douban",
    "name": "🎬┣豆瓣┫首页",
    "type": 3,
    "api": "csp_Douban",
    "indexs": 0
},
{
    "key": "csp_YGP",
    "name": "🎬┣电视┫直播",
    "type": 3,
    "api": "https://cnb.cool/my-liuyun/TVbox/-/git/raw/main/lib/glzb.js"
},
{
    "key": "csp_热播",
    "name": "🎊┃影視┃热播",
    "type": 3,
    "api": "csp_AppRJ",
    "ext": {"url": "http://v.rbotv.cn"}
},
{
    "key": "csp_快映fox",
    "name": "🎞┃影視┃快映",
    "type": 3,
    "api": "csp_AppFox",
    "ext": "https://www.pjb777.top/ky4kbgq7b273.json"
},
{
    "key": "csp_ixcyy",
    "name": "💢┃影視┃星晨",
    "type": 3,
    "api": "csp_Ixcyy",
    "ext": "https://www.ixcyy.tv"
},
{
    "key": "csp_蛋蛋鸭",
    "name": "🦆┃影視┃看鸭",
    "type": 3,
    "api": "csp_Kanya",
    "quick": 1,
    "ext": "https://www.kankanya.pro"
},
{
    "key": "csp_河豚",
    "name": "🐬┃影視┃河豚",
    "type": 3,
    "api": "csp_AppHT",
    "indexs": 0
},
{
    "key": "csp_搜剧AI",
    "name": "🎈┃影視┃搜剧",
    "type": 3,
    "api": "csp_SouJu",
    "indexs": 0
},
{
    "key": "csp_懂片",
    "name": "🥨┃影視┃懂片",
    "type": 3,
    "api": "csp_DongPian"
},
{
    "key": "csp_秋蝉",
    "name": "🛸┃影視┃秋蝉",
    "type": 3,
    "api": "csp_Bdjmcc",
    "indexs": 0
},  
{
    "key": "csp_农民",
    "name": "🌾┃影視┃农民",
    "type": 3,
    "api": "csp_Wwys",
    "ext": "https://vip.wwgz.cn:5200"
},
{
    "key": "csp_天堂",
    "name": "🎡┃影視┃天堂",
    "type": 3,
    "api": "csp_AppYsV2",
    "ext": "http://39.105.18.5:5565/api.php/app/"
},
{
    "key" : "csp_爱影" , 
    "name" : "💋┃影視┃爱影" , 
    "type": 3,
    "api": "csp_Jpys",
    "ext": "https://www.gs4x7nq4.com,https://www.sunnafh.com"
},
{
    "key": "csp_韩圈",
    "name": "🌼┃影視┃韩圈",
    "type": 3,
    "api": "csp_Hxq",
    "indexs": 0
},
{
    "key": "电视王",
    "name": "🌼┃影視┃朝鲜",
    "type": 3,
    "api": "csp_AppTVZZANG",
    "ext": {
    "site": ["https://tvzzang5.com"]}
},
{
    "key": "csp_咕噜",
    "name": "🍩┃影視┃咕噜",
    "type": 3,
    "api": "csp_Gulu",
    "indexs": 0
},
{
    "key": "csp_独播",
    "name": "🎯┃影視┃独播",
    "type": 3,
    "api": "csp_Duboku",
    "indexs": 0
},
{
    "key": "csp_八戒",
    "name": "🐖┃影視┃八戒",
    "type": 3,
    "api": "csp_AppBJ",
    "indexs": 0
},
{
    "key": "csp_1905",
    "name": "🎞┃影視┃老片",
    "type": 3,
    "api": "csp_Web1905",
    "indexs": 0
},
{
    "key": "csp_哔哩视频",
    "name": "🧶┃哔哩┃视频",
    "type": 3,
    "api": "csp_BiliYS",
    "ext": {"cookie": "http://127.0.0.1:9978/file/TVBox/bili_cookie.txt"}
},
{
    "key": "csp_蓝鸟",
    "name": "🐦┃蓝鸟┃APP",
    "type": 3,
    "api": "csp_AppQi",
    "ext": {
    "url": "http://103.217.190.91:7788",
    "dataKey": "oW5UxZ5kWVr1DI69",
    "dataIv": "oW5UxZ5kWVr1DI69",
    "init": "initV122",
    "ua": "okhttp/3.10.0"}
},
{
    "key": "师兄",
    "name": "💠┃师兄┃APP",
    "type": 3,
    "api": "csp_AppV7",
    "ext": {
    "host": "http://app.arkplansuk.com/ndsx.php",
    "version": "4.0.6",
    "version_number": "4006",
    "pk_id": "com.qdsj.zxt.hzjc",
    "build_time": "1790053427039",
    "sign_md5": "56a4bb80bd67422e9c5b48f003d445c8",
    "apk_length": "59954699",
    "platform": "",
    "platform_version": "TP1A.220624.014",
    "user_agent": "Dart/3.11 (dart:io)",
    "private_key": "MIICdgIBADANBgkqhkiG9w0BAQEFAASCAmAwggJcAgEAAoGBAO9omsi+ys7fmBH3w1d0DfvRAQlj0wLB1BI3Xsb9WSiu4lEc1Me+XubnzTxaQPCBbnuZURerRrO981n9GhsQkDcWmtW+X1mpCllOWt8bbnWwKPsHqemRFxncDWE/d0nA9yrZn6nLVy/J7DJ3cVJlIs9bNLArqEiR8KVrAf1PNSLXAgMBAAECgYBGPn3z2q8s5cP7uaOSHFYiBZ/1PlniXDa6JY7ked9YJX/35qqz9LJps6evRpf5OTDOiRyXAkUbZedqBu5K9KArSGVyxp/Vym4b0siEVeM8qq9Gbf74lHPH+L+X/NmXemydwZHR1lU9PiLJVMsh8o6aAazkB8ijZcsNMyYZUSH36QJBAPvHq511Uz45lx5BtVSZClcUnqPRFSmNnRdjATikDzFTObemnGJU3eL/7VIPWtjEj9LvGP/WyX6gyo1zKc8BRtUCQQDza9oFnSmMHPkvrll/zMxcy3FeOTW0hctBhdIMbBmjJJyhlfTmBOvxwm8I91F05ydkSZ1yLuLhAjLxbjqs2fD7AkB/KOHQvW+UTqu22ULGfiCNyFkyrSc9/EqphBQa0ijmJX1R9nCm7Ou/eLgYKK8eKW/l/WGn3IeZT4XdGJu185QdAkBthqmivQRktuSoP5qlllCdsCxiaPtxLoI2CTBpxnoCngab7g0zMiO3s/Sh5CYSo69lwHnHVrFe7M5fM2nTPHzhAkEAiJETUvYFwCVKNGTYMzUg7v3QblqYXB+IhzcU37sHZOn6a46V5eJDadavIvuEmoxJHWTybi+1ZkN7LeUUg4ylCw=="
    }
},
{
    "key": "csp_魔方",
    "name": "💠┃魔方┃APP",
    "type": 3,
    "api": "csp_AppGet",
    "ext": {
    "url": "https://www.douy32mf.top",
    "dataKey": "1234567887654321",
    "dataIv": "1234567887654321",
    "init": "initV122",
    "ua": "okhttp/3.10.0"}
},
{
    "key": "csp_云朵",
    "name": "☁┃云朵┃APP",
    "type": 3,
    "api": "csp_YunDuo",
    "ext": {
    "host": "https://323433ssdfd.top",
    "finger": "WF-2c064bc5b3400788f31b848849bc3a60f835423ba2dfe69d7ea93974c216e4f2",
    "aid": "com.web.player",
    "sk": "WEB-50a8e9c84a1dc05669a692ded99a2dac46527229e607a7be15db88dbc59059d1",
    "client": "8f3d2a1c7b6e5d4c9a0b1f2e3d4c5b6a",
    "sign": "ddtvf65f3a83d6d9ad6f"}
},
{
    "key": "csp_苹果",
    "name": "🍏┃苹果┃APP",
    "type": 3,
    "api": "csp_AppDrama",
    "ext": {
    "appName": "小苹果",
    "dataKey": "S0VNDTJHOFHHCNMRAW5IV2TOS2PBPQ==",
    "dataIv": "OC1A06E197EF10CF3F6058CA7A803B5E",
    "pkg": "com.juechufsh.android.xpg1",
    "host": "",
    "site": "https://xpgandroid03-1372779881.cos.ap-beijing.myqcloud.com/app_xpg_android.txt",
    "version": "1.0.0.3",
    "publicKey": "MIGfMA0GCSqGSIb3DQEBAQUAA4GNADCBiQKBgQCduNEnfxGaLuQRk5ABzXHhPV43zi00sCHjLo8BYc+Wi6xXm2b4v0i28Sq4WlNCKhseft9fz8kO/qLr6/022o1RcuOU7e4GFL3U9WnNODwRBYSYWd+K8nqpI/tAUDmZEBGRWqjrc7x6aMl3A+xpnWkLbPCLsuhbuuUE3tv09oeOpwIDAQAB"}
},
{
    "key": "csp_华谊",
    "name": "🇨🇳┃华谊┃APP",
    "type": 3,
    "api": "csp_AppDrama",
    "ext": {
    "appName": "华谊",
    "publicKey": "MIGfMA0GCSqGSIb3DQEBAQUAA4GNADCBiQKBgQCr8SzZhjYy+rsya1K09t8d2K50pWFoBkgUqMpKOiW+3IEVKd4eTdvg9RSOjQ82kypL6R9BnsmrS1V8s4PVDwjQbUtYhTPPC9Hz16qY7rpD6m0d2vr09/UpWQ5uOy9PR0QTrsioveZ+DIe9jc3C+zBCu/kZSY/R8stwJoiitki3gwIDAQAB",
    "dataKey": "V04XQZNYRWN6T0JODZFIAG5CTZB3PT0=",
    "dataIv": "OC1A06E197EF10CF3F6058CA7A803B5E",
    "pkg": "com.lxf.sncgtzxyx",
    "host": "",
    "site": "https://1851089669.cdn.123clouddisk.com/1851089669/44107727",
    "version": "6.0.0.1",
    "decrypt": "0"}
},
{
    "key": "csp_banriys",
    "name": "🌗┃半日┃APP",
    "type": 3,
    "api": "csp_App99",
    "ext": {
    "host": "http://103.217.190.91:19987/app/bn",
    "appkey": "24d625a8a29b4700a1a294c6f3b29e2c",
    "versionName": "3.5.8",
    "name": "半日闲",
    "package": "com.yf.lelian",
    "buildNumber": "2001",
    "buildSignature": "A40DA80A59D170CAA950CF15C18C454D47A39B26989D8B640ECD745BA71BF5DC"}
},
{
    "key": "剧圈99",
    "name": "🌗┃剧圈┃APP",
    "type": 3,
    "api": "csp_App99",
    "ext": {
    "host": "http://124.221.3.182:19987/app/bn",
    "appkey": "d1f0c269eab74d93821fffc9befdbbba",
    "versionName": "1.2.0",
    "name": "剧圈圈",
    "package": "com.qingtangxiaozhuan.xyz",
    "buildNumber": "2002",
    "buildSignature": "054FA8DDA4319C6B6A9B954CA5777541C993F00B1B0BD4394F7EDE48184C4594"}
},
{
    "key": "ShortHaokan",
    "name": "♨️┃短劇┃豪堪",
    "type": 3,
    "api": "csp_ShortHaokan",
    "genre": "shortdrama"
},
{
    "key": "ShortWeiguan",
    "name": "♨️┃短劇┃围观",
    "type": 3,
    "api": "csp_ShortWeiguan",
    "genre": "shortdrama"
},
{
    "key": "ShortXingya",
    "name": "♨️┃短劇┃星星",
    "type": 3,
    "api": "csp_ShortXingya",
    "genre": "shortdrama"
},
{
    "key": "ShortQimao",
    "name": "♨️┃短劇┃七猫",
    "type": 3,
    "api": "csp_ShortQimao",
    "genre": "shortdrama"
},
{
    "key": "ShortHema",
    "name": "♨️┃短劇┃河马",
    "type": 3,
    "api": "csp_ShortHema",
    "genre": "shortdrama"
},
{
    "key": "小酷短剧",
    "name": "♨️┃短劇┃小酷",
    "type": 3,
    "api": "https://testingcf.jsdelivr.net/gh/LIUJEI/TS@main/TS/小酷.js",
    "genre": "shortdrama"
},
{
    "key": "csp_BiliMV",
    "name": "🎸┃哔哩┃音乐",
    "type": 3,
    "api": "csp_Bili",
    "ext": {
    "json": "https://testingcf.jsdelivr.net/gh/LIUJEI/TS@main/TS/音乐.json",
    "cookie": "http://127.0.0.1:9978/file/TVBox/bili_cookie.txt"}
},
{
    "key": "csp_Kugouyy",
    "name": "🎸┃酷狗┃音乐",
    "type":3,
    "api":"https://cnb.cool/my-liuyun/TVbox/-/git/raw/main/YY/酷狗.js",
    "changeable":0
},
{
    "key": "csp_kwms",
    "name": "🎸┃酷我┃音乐",
    "type": 3,
    "api": "csp_Kuwo",
    "ext": {
    "classes": [{"type_name": "酷我","type_id": "Kuwo"}]}
},
{
    "key": "csp_QiShui",
    "name": "🎸┃汽水┃音乐",
    "type": 3,
    "api": "csp_QiShui",
    "ext": {
    "classes": [{"type_name": "汽水","type_id": "QiShui"}]}
},
{
    "key": "csp_Djuu",
    "name": "📻┃车载┃音乐",
    "type": 3,
    "api": "csp_Djuu",
    "indexs" : 0
},
{
    "key": "QingtingFM",
    "name": "📻┃蜻蜓┃FM",
    "type": 3,
    "api": "csp_QingtingFM",
    "indexs" : 0
},
{
    "key": "TingJinxia",
    "name": "📢┃堇夏┃听书",
    "type": 3,
    "api": "csp_TingJinxia",
    "ext": "https://m.ting15.com"
},
{
    "key": "AppLY",
    "name": "📢┃戏曲┃多多",
    "type": 3,
    "api": "csp_AppLY",
    "indexs" : 0
},
{
    "key": "飞球体育",
    "name": "⚽┃飞球┃体育",
    "type": 3,
    "api": "csp_SportsFeiqiu",
    "indexs" : 0
},
{
    "key": "咖啡",
    "name": "⚽┃咖啡┃体育",
    "type": 3,
    "api": "csp_SportsKafei",
    "indexs" : 0
},
{
    "key": "dr_腾云驾雾",
    "name": "🐧┃腾讯┃官源",
    "type": 3,
    "api": "https://cnb.cool/my-liuyun/TVbox/-/git/raw/main/lib/drpy2.min.js",
    "ext": "https://cnb.cool/my-liuyun/TVbox/-/git/raw/main/YY/腾云.js"
},
{
    "key": "dr_奇珍异兽",
    "name": "🧃┃奇艺┃官源",
    "type": 3,
    "api": "https://cnb.cool/my-liuyun/TVbox/-/git/raw/main/lib/drpy2.min.js",
    "ext": "https://cnb.cool/my-liuyun/TVbox/-/git/raw/main/YY/奇珍.js"
},
{
    "key": "dr_百忙无果",
    "name": "🥭┃芒果┃官源",
    "type": 3,
    "api": "https://cnb.cool/my-liuyun/TVbox/-/git/raw/main/lib/drpy2.min.js",
    "ext": "https://cnb.cool/my-liuyun/TVbox/-/git/raw/main/YY/百忙.js"
},
{
    "key": "dr_优酷",
    "name": "🧲┃优酷┃官源",
    "type": 3,
    "api": "https://cnb.cool/my-liuyun/TVbox/-/git/raw/main/lib/drpy2.min.js",
    "ext": "https://cnb.cool/my-liuyun/TVbox/-/git/raw/main/YY/优酷.js"
},
{
    "key": "配置中心",
    "name": "📥┃网盘┃配置",
    "type": 3,
    "api": "csp_Config",
    "indexs": 0,
    "style": {"type": "oval"}
},
{
    "key": "网盘分享",
    "name": "📥┃网盘┃资源",
    "type": 3,
    "api": "csp_PanShare",
    "ext": "https://testingcf.jsdelivr.net/gh/LIUJEI/TS@main/TS/wp.json"
},
{
    "key": "玩耦",
    "name": "💯┃玩耦┃4K臻享",
    "type": 3,
    "api": "csp_Wogg",
    "ext": {
    "site": [
    "https://woggpan.888484.xyz",
    "https://wogg.xxooo.cf",
    "http://www.wogg.live",
    "https://www.wogg.net",
    "https://woggpan.xxooo.cf"]}
},
{
    "key": "木偶",
    "name": "💯┃木偶┃4K臻享",
    "type": 3,
    "api": "csp_PanWebShare",
    "ext": {
    "site": [
    "http://www.muoua.top",
    "https://666.666291.xyz",
    "https://123.666291.xyz",
    "https://333.333291.xyz"]}
},
{
    "key": "花卷真彩",
    "name": "💯┃花卷┃4K臻彩",
    "api": "csp_HJZhenCai",
    "type": 3,
    "ext": {
    "site": [
    "https://www.hjzhencai.top",
    "https://www.huanjuanwp.shop"]}
},
{
    "key": "快映",
    "name": "💯┃快映┃4K臻享",
    "type": 3,
    "api": "csp_PanWebShare",
    "ext": {
    "site": [
    "http://xsayang.fun",
    "http://38.76.197.172:12521"]}
},
{
    "key": "蜡笔",
    "name": "💯┃蜡笔┃4K臻享",
    "type": 3,
    "api": "csp_PanWebShare",
    "ext": {
    "site": [
    "https://www.fmcf.fun",
    "https://www.mmpanpan.site",
    "http://tvpanpan.site",
    "http://www.tvpanpan.site"]}
},
{
    "key": "多多",
    "name": "💯┃多多┃4K臻享",
    "type": 3,
    "api": "csp_PanWebShare",
    "ext": {
    "site": [
    "https://tv.yydsys.top",
    "https://tv.yydsys.cc",
    "https://tv.214521.xyz"]}
},
{
    "key": "欧哥",
    "name": "💯┃欧哥┃4K臻享",
    "type": 3,
    "api": "csp_PanWebShare",
    "ext": {
    "site": [
    "https://woog.nxog.eu.org",
    "https://woog.nxog.fun",
    "https://woog.nxog.eu.org",
    "https://woog.430520.xyz"]}
},
{
    "key": "虎斑",
    "name": "💯┃虎斑┃4K臻享",
    "type": 3,
    "api": "csp_PanWebShare",
    "ext": {
    "site": [
    "http://xhban.xyz",
    "http://38.76.197.172:16969"]}
},
{
    "key": "liuliys",
    "name": "🇨🇳┣☪琉✿璃┫专用",
    "type": 3,
    "api": "https://testingcf.jsdelivr.net/gh/LIUJEI/TS@main/TS/琉璃.js",
    "indexs": 0
},
{
    "key": "csp_Notice",
    "name": "🇨🇳┣☪公✿告┫信息",
    "type": 3,
    "api": "csp_Notice",
    "jar": "https://cnb.cool/my-liuyun/TVbox/-/git/raw/main/lib/liuli.php",
    "ext": "https://cnb.cool/my-liuyun/TVbox/-/git/raw/main/lib/公告.php"
}
],
"parses": [	
{
    "name": "观潮",
    "type": 1,
    "url": "http://zxy-th1.jsszks.dpdns.org:8090/?url="
},
{
    "name": "闪电",
    "type": 4,
    "url": "https://bfq.txnp.cn/excessive?url="
},   
{
    "name":"8090g",
    "type":0,
    "url":"https://www.8090g.cn/jiexi/?url="
},   
{
    "name": "云解",
    "type": 0,
    "url": "https://yparse.ik9.cc/index.php?url="
},
{
    "name": "淘片",
    "type": 0,
    "url": "https://jx.yparse.com/index.php?url="
},
{
    "name": "七七",
    "type": 0,
    "url": "https://jx.77flv.cc/?url="
},
{
    "name": "冰豆",
    "type": 0,
    "url": "https://bd.jx.cn/?url="
},
{
    "name": "盘古",
    "type": 0,
    "url": "https://www.playm3u8.cn/jiexi.php?url="
},
{
    "name": "夜幕",
    "type": 0,
    "url": "https://yemu.xyz/?url="
},
{
    "name":"云播",
    "type":0,
    "url":"https://jx.aidouer.net/?url=",
    "ext":{"referer":"https://jiejie.uk/"}
},
{
    "name": "腾讯",
    "type": 1,
    "url": "http://zq0143yimmi.xian.zxtongshuo.cn/qq.php?url="
}, 
{
    "name": "虾米",
    "type": 0,
    "url": "https://jx.xmflv.com/?url="
},
{
    "name": "咸鱼",
    "type": 0,
    "url": "https://jx.xymp4.cc/?url="
}],
	
"flags":["youku","qq","QQ","iqiyi","qiyi","letv","sohu","pptv","PPTV","mgtv","wasu","bilibili","m1905","seven","m78","mtv","sjs","dbs","yds","HNB","JL4K"],
	
"lives": [
{
    "name": "📺魔盒💓直播",
    "type":0,
    "url":"https://cnb.cool/my-liuyun/TVbox/-/git/raw/main/lib/yyzb.php",
    "changeable": 0
}],
"ads": ["wan.51img1.com","iqiyi.hbuioo.com","vip.ffzyad.com"]}
