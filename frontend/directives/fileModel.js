(function () {
  'use strict';

  angular
    .module('booksApp')
    .directive('fileModel', ['$parse', function ($parse) {
      return {
        restrict: 'A',
        link: function (scope, element, attrs) {
          var model = $parse(attrs.fileModel);
          element.on('change', function () {
            scope.$apply(function () {
              model.assign(scope, element[0].files[0] || null);
            });
          });
        }
      };
    }]);
})();
