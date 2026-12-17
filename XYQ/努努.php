{
  "version": 1,
  "name": "努努影院",
  "ua": "",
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
  "homeUrl": "http://www.sdzemu.com/",
  "cate": {
    "manual": {
      "电影": "dianying",
      "连续剧": "lianxuju",
      "综艺": "zongyi",
      "动漫": "dongman"
    }
  },
  "home": {
    "mode": "html",
    "node": ".lists-content li",
    "name": "h2 a",
    "id": "a.thumbnail@href",
    "img": "img@src",
    "mark": ".note span"
  },
  "category": {
    "url": "http://www.sdzemu.com/t/{cateId}-{catePg}.html",
    "mode": "html",
    "node": ".lists-content li",
    "name": "h2 a",
    "id": "a.thumbnail@href",
    "img": "img@src",
    "mark": ".note span",
    "pageCount": "a.page_link"
  },
  "detail": {
    "url": "http://www.sdzemu.com{vid}",
    "mode": "html",
    "node": "body",
    "name": "h1.product-title",
    "nameR": "^\\s*([^\\(（]+)",
    "img": "img.thumb@src",
    "year": "h1.product-title span",
    "yearR": "((19|20)\\d{2})",
    "cate": ".product-excerpt:contains(类型)",
    "cateR": "类型[：:]\\s*(.+)",
    "area": ".product-excerpt:contains(地区)",
    "areaR": "地区[：:]\\s*(.+)",
    "actor": ".product-excerpt:contains(主演)",
    "actorR": "主演[：:]\\s*(.+)",
    "director": ".product-excerpt:contains(导演)",
    "directorR": "导演[：:]\\s*(.+)",
    "desc": ".product-excerpt p",
    "playFrom": {
      "node": ".listab",
      "name": "text"
    },
    "playList": {
      "node": "#slider .playlist",
      "name": "a[href*=\"/p/\"]",
      "id": "@href"
    }
  },
  "play": {
    "url": "http://www.sdzemu.com{playUrl}",
    "regex": "url=(https?://[^\"']+\\.m3u8[^\"']*)",
    "referer": "http://www.sdzemu.com/"
  }
}
