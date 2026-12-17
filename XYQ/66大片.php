{
  "version": 1,
  "name": "66大片网",
  "ua": "",
  "referer": "https://www.66dpw.vip/",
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
  "homeUrl": "https://www.66dpw.vip/",
  "cate": {
    "manual": {
      "电影": "1",
      "剧集": "3",
      "短剧": "4",
      "综艺": "5",
      "动漫": "2"
    }
  },
  "home": {
    "mode": "html",
    "node": "a.module-poster-item",
    "name": ".module-poster-item-title",
    "id": "@href",
    "idR": "/voddetail/(\\d+)",
    "img": "img@data-original",
    "mark": ".module-item-note"
  },
  "category": {
    "url": "https://www.66dpw.vip/vodtype/{cateId}-{catePg}.html",
    "mode": "html",
    "node": "a.module-poster-item",
    "name": ".module-poster-item-title",
    "id": "@href",
    "idR": "/voddetail/(\\d+)",
    "img": "img@data-original",
    "mark": ".module-item-note",
    "pageCount": ".module-item-douban"
  },
  "search": {
    "url": "https://www.66dpw.vip/index.php/ajax/suggest?wd={wd}&mid=1",
    "method": "GET",
    "mode": "json",
    "node": "list",
    "name": "name",
    "id": "id",
    "img": "pic"
  },
  "detail": {
    "url": "https://www.66dpw.vip/voddetail/{vid}.html",
    "mode": "html",
    "name": "h1",
    "img": ".module-info-poster img@data-original",
    "year": ".module-info-tag-link:nth-child(1) a",
    "area": ".module-info-tag-link:nth-child(2) a",
    "cate": ".module-info-tag-link:nth-child(3)",
    "actor": ".module-info-item:contains(主演) .module-info-item-content",
    "director": ".module-info-item:contains(导演) .module-info-item-content",
    "desc": ".module-info-introduction-content",
    "playFrom": {
      "node": ".module-tab-item",
      "name": "span"
    },
    "playList": {
      "node": ".module-play-list-content",
      "name": "a.module-play-list-link",
      "id": "@href"
    }
  },
  "play": {
    "url": "https://www.66dpw.vip{playUrl}",
    "lazy": true,
    "referer": "https://www.66dpw.vip/"
  }
}
