document.addEventListener("DOMContentLoaded", () => {
	const { pathname, search, hash } = window.location;
	const isChinese = /^\/cn(\/|$)/.test(pathname);

	// /cn/villa -> /villa   |   /cn -> /
	const enPath = pathname.replace(/^\/cn(?=\/|$)/, "") || "/";
	// /villa -> /cn/villa
	const cnPath = "/cn" + enPath;

	const en = document.getElementById("lang-en");
	const cn = document.getElementById("lang-cn");

	en.href = enPath + search + hash;
	cn.href = cnPath + search + hash;

	(isChinese ? cn : en).setAttribute("aria-current", "true");
});
