(function ($) {
  function renderOption(option) {
    if (!option.id) {
      return option.text;
    }

    return $(
      '<span style="display: inline-flex; align-items: center; gap: 8px">',
    )
      .append(
        $('<img alt="" width="20" height="20">').attr(
          "src",
          iconField.baseUrl + option.id + ".svg",
        ),
      )
      .append(document.createTextNode(option.text));
  }

  acf.addFilter("select2_args", function (args, $select, settings, field) {
    if (field.get("key") !== iconField.key) {
      return args;
    }

    args.templateResult = renderOption;
    args.templateSelection = renderOption;

    return args;
  });
})(jQuery);
