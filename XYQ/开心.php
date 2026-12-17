{
  "version": 1,
  "name": "开心影院",
  "ua": "",
  "referer": "https://www.kxyy1.cc/",
  "encoding": "utf-8",
  "adultFilter": true,
  "exclude": {
    "cate": [
      "伦理",
      "倫理",
      "福利",
      "两性",
      "兩性",
      "三级",
      "三級",
      "写真",
      "寫真",
      "色情",
      "里番",
      "情色",
      "成人"
    ],
    "vod": [
      "伦理",
      "倫理",
      "福利",
      "两性",
      "兩性",
      "三级",
      "三級",
      "写真",
      "寫真",
      "色情",
      "澀情",
      "里番",
      "裡番",
      "情色",
      "成人",
      "无码",
      "無碼",
      "自拍",
      "偷拍",
      "调教",
      "公益",
      "广告",
      "廣告",
      "招聘",
      "花絮",
      "预告",
      "預告",
      "MV",
      "招生"
    ]
  },
  "homeUrl": "https://www.kxyy1.cc/",
  "cate": {
    "manual": {
      "电影": "dianying",
      "电视剧": "dianshiju",
      "综艺": "zongyi",
      "动漫": "dongman",
      "短剧": "duanju"
    }
  },
  "home": {
    "mode": "html",
    "node": ".card-link",
    "name": "h3",
    "id": "a@href",
    "idR": "/voddetail/(\\d+)",
    "img": "img@data-src",
    "mark": ".ribbon"
  },
  "category": {
    "url": "https://www.kxyy1.cc/vodtype/{cateId}.html",
    "mode": "html",
    "node": ".card-link",
    "name": "h3",
    "id": "a@href",
    "idR": "/voddetail/(\\d+)",
    "img": "img@data-src",
    "mark": ".ribbon"
  },
  "search": {
    "url": "https://www.kxyy1.cc/vodsearch/-------------.html?wd={wd}",
    "method": "GET",
    "mode": "html",
    "node": ".card-link",
    "name": "h3",
    "id": "a@href",
    "idR": "/voddetail/(\\d+)",
    "img": "img@data-src",
    "mark": ".ribbon"
  },
  "detail": {
    "url": "https://www.kxyy1.cc/voddetail/{vid}.html",
    "node": "html",
    "name": "h1",
    "nameR": "^(.+?)\\s*\\(\\d{4}\\)",
    "img": "meta[property=og:image]@content",
    "year": "h1",
    "yearR": "\\((\\d{4})\\)",
    "area": "p:has(strong:contains(制片国家))",
    "areaR": "[：:]\\s*\\[?([^\\]]+)\\]?",
    "actor": "p:has(strong:contains(主演))",
    "actorR": "主演[：:]\\s*(.+)",
    "director": "p:has(strong:contains(导演))",
    "directorR": "导演[：:]\\s*(.+)",
    "mark": "p:has(strong:contains(摘要))",
    "markR": "摘要[：:]\\s*(.+)",
    "desc": "#synopsis .card-body",
    "playFrom": {
      "node": ".nav-tabs a",
      "name": "text"
    },
    "playList": {
      "node": ".tab-pane",
      "name": "a.btn-square",
      "id": "@href"
    }
  },
  "play": {
    "url": "https://www.kxyy1.cc{playUrl}",
    "lazy": true,
    "referer": "https://www.kxyy1.cc/"
  }
}
