/** The element a URL fragment names. `location.hash` and `link.hash` are percent-encoded, ids are not. */
export function fragmentTarget(hash) {
	const id = hash.slice(1)
	try {
		return document.getElementById(decodeURIComponent(id))
	} catch {
		return document.getElementById(id)
	}
}
