const adresse = import.meta.env.VITE_WP
	+ '/wp-json/wp/v2/leistungen'
	+ '?orderby=menu_order&order=asc&per_page=100'
	+ '&_fields=id,karte'

export async function ladeLeistungen(signal) {
	const antwort = await fetch(adresse, { signal })
	if (!antwort.ok) {
		throw new Error(`WordPress antwortet mit ${antwort.status}`)
	}
	return antwort.json()
}
