class Utils {
    getColApiRessourceName(name : string, value : string): string {
        return this.getItemApiRessourceName(name) + "/" + value
    }

    getItemApiRessourceName(name : string): string {
        return "/api/" + name + "s"
    }

    addParameters(term: string = "", group: string = "", property: string = "title"): string {
        let parameters = ""
        let nbParams = 0
        let begin = "?"
        if (term != "") {
            parameters = parameters + begin + property + "=" + encodeURI(term)
            nbParams++
            begin = "&"
        }

        if (group != "") {
            parameters = parameters + begin + "groups" + encodeURI("[]") + "=" + group
            nbParams++
            begin = "&"
        }

        return parameters
    }
}

export default new Utils