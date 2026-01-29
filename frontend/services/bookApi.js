(function () {
  'use strict';

  angular
    .module('booksApp')
    .factory('BookApi', ['$http', function ($http) {
      var baseUrl = '/api/books';

      function normalizeListResponse(response) {
        if (Array.isArray(response.data)) {
          return response.data;
        }
        if (response.data && Array.isArray(response.data.items)) {
          return response.data.items;
        }
        return [];
      }

      return {
        list: function (params) {
          return $http.get(baseUrl, { params: params || {} }).then(normalizeListResponse);
        },
        create: function (payload, isMultipart) {
          var config = {};
          if (isMultipart) {
            config = {
              headers: { 'Content-Type': undefined },
              transformRequest: angular.identity
            };
          }
          return $http.post(baseUrl, payload, config).then(function (response) {
            return response.data;
          });
        }
      };
    }]);
})();
