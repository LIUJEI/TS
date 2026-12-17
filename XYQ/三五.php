{
  "version": 1,
  "name": "555电影",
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
  "homeUrl": "https://555k64.com/",
  "cate": {
    "manual": {
      "电影": "1",
      "电视剧": "2",
      "综艺": "3",
      "动漫": "4",
      "短剧": "126"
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
    "url": "https://555k64.com/vodshow/{cateId}--------{catePg}---.html",
    "mode": "html",
    "node": "a.module-poster-item",
    "name": ".module-poster-item-title",
    "id": "@href",
    "idR": "/voddetail/(\\d+)",
    "img": "img@data-original",
    "mark": ".module-item-note",
    "pageCount": "#page .page-link",
    "filterUrl": "https://555k64.com/vodshow/{cateId}--{by}---------.html"
  },
  "detail": {
    "url": "https://555k64.com/voddetail/{vid}.html",
    "mode": "html",
    "node": "body",
    "name": ".module-info-heading h1",
    "img": ".module-info-poster img@data-original",
    "cate": ".module-info-tag-link:nth-child(3) a",
    "year": ".module-info-tag-link a[title*='20']",
    "yearR": "((19|20)\\d{2})",
    "area": ".module-info-tag-link:nth-child(2) a",
    "actor": ".module-info-item:contains(主演)",
    "actorR": "主演[：:]\\s*(.+)",
    "director": ".module-info-item:contains(导演)",
    "directorR": "导演[：:]\\s*(.+)",
    "desc": ".module-info-introduction-content",
    "playFrom": {
      "node": ".module-tab-item span",
      "name": "text"
    },
    "playList": {
      "node": ".module-list.sort-list",
      "name": "a.module-play-list-link",
      "id": "@href"
    }
  },
  "play": {
    "url": "https://555k64.com{playUrl}",
    "lazy": true,
    "referer": "https://555k64.com/"
  },
  "search": {
    "url": "https://555k64.com/vodsearch/-------------.html?wd={wd}",
    "method": "GET",
    "mode": "html",
    "node": "a.module-poster-item",
    "name": ".module-poster-item-title",
    "id": "@href",
    "idR": "/voddetail/(\\d+)",
    "img": "img@data-original",
    "mark": ".module-item-note"
  },
  "filter": {
    "1": [
      {
        "key": "by",
        "name": "排序",
        "value": [
          {
            "n": "全部",
            "v": ""
          },
          {
            "n": "时间排序",
            "v": "time"
          },
          {
            "n": "人气排序",
            "v": "hits"
          },
          {
            "n": "评分排序",
            "v": "score"
          }
        ]
      }
    ],
    "2": [
      {
        "key": "by",
        "name": "排序",
        "value": [
          {
            "n": "全部",
            "v": ""
          },
          {
            "n": "时间排序",
            "v": "time"
          },
          {
            "n": "人气排序",
            "v": "hits"
          },
          {
            "n": "评分排序",
            "v": "score"
          }
        ]
      }
    ],
    "3": [
      {
        "key": "by",
        "name": "排序",
        "value": [
          {
            "n": "全部",
            "v": ""
          },
          {
            "n": "时间排序",
            "v": "time"
          },
          {
            "n": "人气排序",
            "v": "hits"
          },
          {
            "n": "评分排序",
            "v": "score"
          }
        ]
      }
    ],
    "4": [
      {
        "key": "by",
        "name": "排序",
        "value": [
          {
            "n": "全部",
            "v": ""
          },
          {
            "n": "时间排序",
            "v": "time"
          },
          {
            "n": "人气排序",
            "v": "hits"
          },
          {
            "n": "评分排序",
            "v": "score"
          }
        ]
      }
    ],
    "126": [
      {
        "key": "by",
        "name": "排序",
        "value": [
          {
            "n": "全部",
            "v": ""
          },
          {
            "n": "时间排序",
            "v": "time"
          },
          {
            "n": "人气排序",
            "v": "hits"
          },
          {
            "n": "评分排序",
            "v": "score"
          }
        ]
      }
    ]
  }
}
