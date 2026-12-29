const servicesUrl = import.meta.env.VITE_WP
	+ '/wp-json/wp/v2/services'
	+ '?orderby=menu_order&order=asc&per_page=100'
	+ '&_fields=id,card'

export async function fetchServices(signal) {
	const response = await fetch(servicesUrl, { signal })
	if (!response.ok) {
		throw new Error(`WordPress: status ${response.status}`)
	}
	return response.json()
}
