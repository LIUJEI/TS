{
  "version": 1,
  "name": "看片狂人",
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
  "homeUrl": "https://www.kpkuang.one/",
  "cate": {
    "manual": {
      "电影": "1",
      "电视剧": "2",
      "综艺": "3",
      "动漫": "4",
      "短剧": "37"
    }
  },
  "home": {
    "mode": "html",
    "node": "li.fed-list-item",
    "name": ".fed-list-count",
    "id": "a.fed-list-pics@href",
    "idR": "/voddetail/(\\d+)/",
    "img": "a.fed-list-pics@data-original"
  },
  "category": {
    "url": "https://www.kpkuang.one/vodtype/{cateId}/page/{catePg}/",
    "mode": "html",
    "node": "li.fed-list-item",
    "name": ".fed-list-count",
    "id": "a.fed-list-pics@href",
    "idR": "/voddetail/(\\d+)/",
    "img": "a.fed-list-pics@data-original"
  },
  "detail": {
    "url": "https://www.kpkuang.one/voddetail/{vid}/",
    "mode": "html",
    "node": "html",
    "name": "h1.uk-card-title a",
    "img": "meta[itemprop=image]@content",
    "cate": "li:contains(分类)",
    "cateR": "分类[：:]\\s*(.+)",
    "year": "li:contains(年份)",
    "yearR": "年份[：:]\\s*(\\d{4})",
    "area": "li:contains(地区)",
    "areaR": "地区[：:]\\s*(.+)",
    "actor": "li:contains(主演)",
    "actorR": "主演[：:]\\s*(.+)",
    "director": "li:contains(导演)",
    "directorR": "导演[：:]\\s*(.+)",
    "desc": "li:contains(简介) div",
    "descR": "简介[：:]\\s*(.+)",
    "playFrom": {
      "node": "a.line-select",
      "name": "@data-linename"
    },
    "playList": {
      "node": ".fed-play-item",
      "name": "a.fed-btns-info[href*=\"/vodplay/\"]",
      "id": "@href"
    }
  },
  "play": {
    "url": "https://www.kpkuang.one{playUrl}",
    "lazy": true,
    "referer": "https://www.kpkuang.one/"
  }
}
