{
  /*-----------------------JAR包接口&壁纸接口(可替换)-----------------------*/
    "spider": "https://gitee.com/lyun_1_0/TS/raw/main/JAR/MS.jar;md5;B48AB3A839E147E5468B3794AA23E28F",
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
    "key": "csp_Dszb",
    "name": "🎬┣电视┫直播",
    "type": 3,
    "api": "https://cnb.cool/my-liuyun/TVbox/-/git/raw/main/lib/glzb.js",
    "indexs": 0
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
    "key": "瓜子影视",
    "name": "🏵┃影視┃瓜子",
    "type": 3,
    "api": "csp_Gz360",
    "ext": {
    "site": [
    "https://sdapi.wjwyms.com",
    "https://apinew.uozvr.com",
    "https://api.w32z7vtd.com",
    "https://apinew.qksov.com",
    "https://apinew.qwepe.com",
    "https://gzapi.45366fut.com",
    "https://gzapi.n55zw7th.com",
    "https://gzapi.tt9butrf.com",
    "https://gzapi.unggfd5u.com"]}
},
{
    "key": "csp_哔哩视频",
    "name": "🧶┃哔哩┃视频",
    "type": 3,
    "api": "csp_BiliYS",
    "ext": {"cookie": "http://127.0.0.1:9978/file/TVBox/bili_cookie.txt"}
},
{
    "key": "csp_南瓜视频",
    "name": "🎃┃南瓜┃APP",
    "type": 3,
    "api": "csp_AppNanG",
    "ext": {
    "appId": "10003",
    "verCode": 58,
    "verName": "1.0.0",
    "pkg": "com.dongyu.movies",
    "appKey": "00823f50736454de37cfef8b260c9e35",
    "appSecret": "aca767d257733a3d97fe125bb9150feb",
    "soMd5": "28922fee11cea66d7e9f2b5c02151b44",
    "apkMd5": "415705b07be237654f9a760306f01c9f",
    "pkgMd5": "725e9c0fda0e0925e234d8256dc08b07",
    "signMd5": "d97197f84e41b05941688809857e0685",
    "host": ["https://nanguasp.oss-cn-hangzhou.aliyuncs.com/nannan07124.json"],
    "newHost": "http://134.175.188.60:4491",
    "bizHost": "http://134.175.188.60:2025",
    "publicKey": "MIIBIjANBgkqhkiG9w0BAQEFAAOCAQ8AMIIBCgKCAQEAsfgFYt5LTHeDslGbyQb836pa/f9FaJa20ZvU3rq2TaT4QxbhzMz0QlXhxyJA78VEooiFzNsOKJDFZAvAYGHid1BvTkqEmwaUD38WN/gOXWPevX20X13kbKlKctbTzqB6CsKLdxYyjB4awtF6o66cVFwLAjPmeePSxiSIoMKaO8jZakhHlPMhIgztAgd09eX+bSM6pve35k9CV5X2GSey7Dtth4DQz/NZVc8HGb79uhyrwH1h6IV3BKgOoqcpsHUcggoV1bJ3IIT0+WUMM8S9Yo2dh9T2EXc+gmIH0UAIxwKxmO1jTNzTDR7BvOCMnJQs5DIUx409BPdLdg4zg0SbmQIDAQAB",
    "privateKey": "MIIEvwIBADANBgkqhkiG9w0BAQEFAASCBKkwggSlAgEAAoIBAQCN9LrnN2+FFW9oTw5ySIQxClbNZyPQyXyueQmsJw9PELWamIvyrVDhsi2862Da83nXRwjzcBsuT3fSq4BETKfRpsOrI3xprN6HyB+aALoYJbdMt5p3liUeyaw9WNxGZ2VhJ+st6ThGNikKRinFgPkOKaocZgefK7MuKI/EJKrj/FFB1WUE1I1/TT5bkIFMmjc8dszKyqxNdDaRgNTNP1Xou0s/tRCgKpmc503wf2h46F94YK6tpbHvYKouCCKps5ieUu+eWsXZmLRfiM0iZQcD0K5wcbrMvWcS/KmElkWPsCOwErpd/EDgeIbVKtsoHPewG8fOta75iCcb8/J56VbZAgMBAAECggEBAI2+8WIvWIvq+3OMfUBgaJ8PU92GP50blAQjmCTuW7r3VF8qM5P+u+ShpkoePnhi5iawJ5/tMTbs4xjZZxrL8EbH3lnk9TYQB6RNkECWuTujbYSNURBYPHihp/sZ39ntJK3+zjbpyedR7Wj05oDwZ8BcmiABQVsOp7xPhD623m0G3wSYtv1bIeCc+vP8pc1kauCPXl5ZyNCUN6XZKH1mvRkGd+VP9hCYr5LOsPVvn3JM8yF5HUJbxltzZVU/m9WcN9D3lcJ9pqpKBd99G1l5zsN+U23+4VvwX8Qhj4ZkNlMCaNndj+6PvhPGMp4+cCpt94I3xh/OqjdrUAd6jnZpioECgYEA709jQ+yFCobRPKzT/PT6KsqVIJJn0FTMXVc1VP5Sn3t5NTQ+iLzOxQRcO1aTNFVgNKhIgsVnVlGh+1Oa2Zor3vXr1eQBjHCZ2zOH+2QdZbRk4GXoOsZ0d203H189SBCTVj20Zd8mL5csBvihIsMjKZ6R62k/mEyOLD+IVuh+axMCgYEAl9sxrVbU1bvGYgHkGWV7BkqYsezOXR65F3eRq8jbNV0YdYN7rnFCStllIJsMCzJBSs2rBD3lcY6/Tk2ThlFIVHVEhgjjRAUIrLHQBJrFKCSusDMGX39Ekk5DZa+5JNak5J7Ikon6klYtDa1G8PFQTJDKTDfQLm/NgryVFS4Np+MCgYEAljLAfcg8NEAroSZkIvbq8OKXOItLRxGB9u+eVIsO9nP7vi3dNdsy96rl7IRI/ea77DDW2eTmF+JChUiS/xJpiJXXADcL1cZyeobcSScr4EKZsdGkMQeP38kXeMRA5TMqFk3CJNIq2GHMS0/Pas8JCb0xnow/UupxrUnu24UumysCgYBKjYuLDVk6gZC45zLEISVQBmmG2LrLztySH9q9msO8JDNw5hdfoi0osChM5LH6ATc68VQnpfeyU6GqYL2vsNIw3M3CfDSPXWVP25BD4nQu7CtzR+m2ErZomdHO54GfC14y+51/DAyfsX02/L4aZm7E2ETpPHGRisQ7jjgnCNAdfwKBgQDSVzfLvsDi2UqbTjyEIeVYPfgm3Owo0fh79rKvinAainQHabVkAezx+RwiJdWeor/08WiyDjFZC86hJOH8gSMLZ2yJw6EVgHqLTvJ+nkYbk0LzvS2gS2h9lDnqOkkKGZBc5l8k/ScCytcDz3WUFEC2TV2CXDj89H14699s1SjpSw=="
  }
},
{
    "key": "csp_橘汁",
    "name": "🍋┃橘汁┃APP",
    "type": 3,
    "api": "csp_AppDrama",
    "ext": {
    "appName": "橘汁",
    "publicKey": "MIGfMA0GCSqGSIb3DQEBAQUAA4GNADCBiQKBgQCr8SzZhjYy+rsya1K09t8d2K50pWFoBkgUqMpKOiW+3IEVKd4eTdvg9RSOjQ82kypL6R9BnsmrS1V8s4PVDwjQbUtYhTPPC9Hz16qY7rpD6m0d2vr09/UpWQ5uOy9PR0QTrsioveZ+DIe9jc3C+zBCu/kZSY/R8stwJoiitki3gwIDAQAB",
    "dataKey": "ZU1DSFFWNENKMDYXVUQRN0ZJDUC4PQ==",
    "dataIv": "OC1A06E197EF10CF3F6058CA7A803B5E",
    "pkg": "com.asjdhjhd.mgd.p3",
    "host": "",
    "site": "https://1848463092.cdn.123clouddisk.com/1848463092/cct/az.txt",
    "version": "3.0.7.0",
    "decrypt": "1"}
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
    "key": "师兄",
    "name": "🐵┃师兄┃APP",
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
    "key": "csp_蓝鸟",
    "name": "🐦┃蓝鸟┃APP",
    "type": 3,
    "api": "csp_AppQi",
    "ext": {
    "site": "https://lanyingjisu.oss-cn-wuhan-lr.aliyuncs.com/lyjszx.txt",
    "dataKey": "oW5UxZ5kWVr1DI69",
    "dataIv": "oW5UxZ5kWVr1DI69",
    "init": "initV122",
    "ua": "okhttp/3.10.0"}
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
    "key": "茉莉Get",
    "name": "🌺┃茉莉┃APP",
    "type": 3,
    "api": "csp_AppGet",
    "ext": {
    "site": "https://allinadmin.oss-cn-hangzhou.aliyuncs.com/bk/9.txt",
    "dataKey": "88689667dce61725",
    "dataIv": "88689667dce61725",
    "ua": "ExoPlayerLib/2.18.1"}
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
    "name": "💢┃优酷┃官源",
    "type": 3,
    "api": "https://cnb.cool/my-liuyun/TVbox/-/git/raw/main/lib/drpy2.min.js",
    "ext": "https://cnb.cool/my-liuyun/TVbox/-/git/raw/main/YY/优酷.js"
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
    "name":"云播",
    "type":0,
    "url":"https://jx.aidouer.net/?url=",
    "ext":{"referer":"https://jiejie.uk/"}
},
{
    "name": "淘片",
    "type": 0,
    "url": "https://jx.yparse.com/index.php?url="
},
{
    "name": "云解",
    "type": 0,
    "url": "https://yparse.ik9.cc/index.php?url="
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
    "name": "夜幕",
    "type": 0,
    "url": "https://yemu.xyz/?url="
},
{
    "name": "咸鱼",
    "type": 0,
    "url": "https://jx.xymp4.cc/?url="
},
{
    "name": "盘古",
    "type": 0,
    "url": "https://www.playm3u8.cn/jiexi.php?url="
},
{
    "name": "观潮",
    "type": 1,
    "url": "http://zxy-th1.jsszks.dpdns.org:8090/?url="
},
{
    "name": "虾米",
    "type": 1,
    "url": "http://8.134.205.252:39466/ceshi/qianyi.php?key=rkd&url="
},
{
    "name": "腾讯",
    "type": 1,
    "url": "http://zq0143yimmi.xian.zxtongshuo.cn/qq.php?url="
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
