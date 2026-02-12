import React, { Component, useEffect, useState } from 'react';
// import input from 'react-validation/build/input';
import { Avatar, Placeholder } from 'rsuite';
import "../styles/profil.css"
import "rsuite/dist/styles/rsuite-default.css";
import authService from '../services/auth.service';
import jobService from '../services/job.service';
import socialNetworksService from '../services/socialNetworks.service';
import UserService from '../services/User.service';
import User from "../models/user";
import { RouteComponentProps } from 'react-router';
import Job from '../models/Job';
import Rate from '../models/Rate';
import Benefit from '../models/Benefit';
import Link from '../models/Link';
import SocialNetwork from '../models/socialNetwork';
import Projects from './profil/Projects';
import Header from './profil/Header';
import About from './profil/About';
import Utils from '../services/utils';
import linkService from '../services/link.service';

interface MatchParams {
    id: number;
}

const Profil: React.FunctionComponent<RouteComponentProps> = (props) => {

    // const [benefit, setBenefit] = useState(new Benefit)

    // const [rate, setRate] = useState(new Rate)

    const [link, setLink] = useState(new Link)
    const [linksToPost, setLinksToPost] = useState([] as Link[])

    // const [job, setJob] = useState(new Job)

    const [user, setUser] = useState(new User)
    const [userToPost, setUserToPost] = useState({})

    const [clicked, setClicked] = useState(false)

    // console.log(props.match.params.id)
    const params =  props.match.params as MatchParams
    const paramId = params.id ?? authService.getId() ?? 1
    // const [id, setId] = useState(props.match.params.id ?? authService.getId())
    console.log(params.id ?? authService.getId())
    // console.log(paramId)
    const currentUser = authService.getCurrentUser()

    const [jobs, setJobs] = useState([] as Job[])

    
    const [socialNetworks, setSocialNetworks] = useState([] as SocialNetwork[])

    // console.log(user)
 
    let changeHandler = ({ currentTarget }: React.ChangeEvent<HTMLInputElement> | React.ChangeEvent<HTMLTextAreaElement>) => {
        // let name = currentTarget.name
        // let value = currentTarget.value

        let { name, value } = currentTarget
        console.log(name, value)
        // this.setState({ [event.target.name]: event.target.value });
        setUser({ ...user, [name]: value })
        setUserToPost({'@id': user['@id'], ...userToPost, [name]: value})
        console.log(userToPost)
    }

    let changeHandlerSelect = ({ currentTarget }: React.ChangeEvent<HTMLSelectElement>) => {
        let { name, value } = currentTarget
        // console.log(name, value)
        // let ressource = "/api/" + name + "s/" + value

        let selectedJob = jobs.filter((job) => {
            return job.id == value 
        })

        setUser({ ...user, [name]: selectedJob[0] })
        setUserToPost({'@id': user['@id'], ...userToPost, [name]: Utils.getColApiRessourceName(name, value)})
        // console.log(userToPost)
    }

    let changeInputLink = ({ currentTarget }: React.ChangeEvent<HTMLInputElement>) => {
        let { name, value } = currentTarget

        let split = name.split("_")
        let socialNetworkIndex = split[1]
        // console.log(split)
        // let linkIndex = split[2]

        // if (typeof user.links[Number.parseInt(linkIndex)] === 'undefined') {
        //     let link = new Link()
        //     link.url = value
            
        //     let network = socialNetworks[Number.parseInt(socialNetworkIndex)]
        //     link.socialNetwork = network
        //     user.links.push(link)
        // } else {
        //     user.links[Number.parseInt(linkIndex)].url = value
        // }
        // // let selectedNetwork = socialNetworks[Number.parseInt(socialNetworkIndex)]

        
        // setUser({...user})
        let selected = socialNetworks[Number.parseInt(socialNetworkIndex)]
        if (typeof selected.links === 'undefined') {
            selected.links = [] as Link[]
            let link = new Link
            link.url = value
            selected.links.push(link)
        } else {
            selected.links[0].url = value
        }
        // console.log(selected)
        // console.log(socialNetworks[Number.parseInt(socialNetworkIndex)])
        
        setSocialNetworks([...socialNetworks])
    }

    // let networkChangeHandler = ({ currentTarget }: React.ChangeEvent<HTMLInputElement>) => {
    let handleSubmitLink = ( e : React.FormEvent<HTMLFormElement>)  => {
        e.preventDefault()
        // const data = new FormData(e.target);
        // data.get('')
        // const { }

        const {name} = e.currentTarget
        // console.log(name)
        // console.log(name.split("network_"))
        let index = name.split("network_")[1]
        let selectedNetwork = socialNetworks[Number.parseInt(index)]
        let selectedLink = selectedNetwork.links[0]

        // console.log(e.target)
        // console.log(e.currentTarget)
        // console.log(e.currentTarget.getElementsByTagName)
        // console.log(e.currentTarget.elements[0])
        // console.log(e.target[0] as HTMLInputElement)

        if (typeof selectedLink.id === "undefined") {
            // post
            

            try {
                linkService.post({
                    url: selectedLink.url, 
                    user: Utils.getColApiRessourceName('user', user.id + ""), 
                    socialNetwork : Utils.getColApiRessourceName('social_network', selectedNetwork.id)
                })
            } catch (error) {
                console.warn(error)
            }
        } else {
            // put
            

            try {
                linkService.put({
                    '@id': Utils.getColApiRessourceName('link', selectedLink.id),
                    id: selectedLink.id,
                    url: selectedLink.url
                })
            } catch (error) {
                console.warn(error)
            }
        }

    }

    let updateUser = () => {
        UserService.putUser(user.id, userToPost as User)
    }

    useEffect(() => {
        // async () => {
        async function init() {
            // setId(props.match.params.id)
            // let userId = id ?? 1
            try {
                const profil = await UserService.getUser(paramId)
                // let realUser = new User(profil)
                // console.log(profil)

                //  // setUser({...profil, [name]: value})
                // // setCredentials({...credentials, [name]: value})
                // const { firstName, email, lastName, job, links, rates } = profil
                // console.log(realUser)
                // let newUser = { ...user, email, firstName, lastName, job, links, rates }
                // console.log(newUser)
                // console.log(user)
                setUser(profil)
                console.log(profil)

                const jobs = await jobService.getJobs()

                setJobs(jobs)

                const networks = await socialNetworksService.getSocialNetworks()

                // console.log(networks)
                let linkNetworks = networks.map((network, index, networks) => {
                    profil.links.map((link) => {
                        if (link.socialNetwork.label == network.label) {
                            // console.log(networks)
                            if (typeof network.links === 'undefined') {
                                network.links = [] as Link[]
                            }
                            // networks[index].links.push(link)
                            network.links.push(link)
                            
                        }
                    })
                    return network
                })

                // console.log(linkNetworks)
                setSocialNetworks(linkNetworks)
                // setSocialNetworks(networks)

            } catch (error) {
                console.log(error)
            }
        }
        init()
    }, [paramId])

    return (
        //    <div>
        //        <div className="avatar-group">
        //             <Avatar circle size="lg" >RS</Avatar>
        //         </div>
        //        Profil
        //     </div>

        <div className="container emp-profile">
            
                <Header 
                    user={user} 
                    currentUser={currentUser} 
                    paramId={paramId} 
                    clicked={clicked} 
                    setClicked={setClicked} 
                    updateUser={updateUser} 
                />
                <div className="row">
                    <div className="col-md-4">
                        <div className="profile-work">
                            <p>WORK LINK</p>

                            {!clicked && user.links.length 
                                ? user.links.map(
                                    (link) => (
                                        <div key={link.id}>
                                            <span>{link.socialNetwork.label}: </span><a href={link.url}>{link.url}</a>
                                        </div>
                                    )
                                )
                                : null   
                            }

                            {!user.links.length && <Placeholder.Paragraph style={{ marginTop: 30 }} />}
                            
                            {clicked && socialNetworks.map((socialNetwork, socialNetworkIndex) => (                             
                                <div key={socialNetwork.id}>
                                    <form method="post" onSubmit={e => handleSubmitLink(e)} name={"network_" + socialNetworkIndex }>
                                                <label htmlFor={"network_" + socialNetworkIndex }>{socialNetwork.label}</label>
                                    {/* {user && user.links.length && user.links.map((link, linkIndex) => (
                                        <>
                                            {link.socialNetwork.label == socialNetwork.label ? 
                                                <input 
                                                            type="text" 
                                                            name={"network_" + socialNetworkIndex + "_" + linkIndex} 
                                                            id={"network_" + socialNetworkIndex + "_" + linkIndex} 
                                                            value={link.url}
                                                            onChange={e => changeInputLink(e)}
                                                        />
                                                : <input 
                                                type="text" 
                                                name={"network_" + socialNetworkIndex + "_new"} 
                                                id={"network_" + socialNetworkIndex + "_new" + linkIndex} 
                                                value={link.url}
                                                onChange={e => changeInputLink(e)}
                                            />
                                            
                                            }
                                        </>
                                    ))
                                    
                                    } */}
                                    {/* {typeof socialNetwork.links === 'undefined' ?
                                        <>
                                            <input 
                                                            type="text" 
                                                            name={"network_" + socialNetworkIndex } 
                                                            id={"network_" + socialNetworkIndex } 
                                                            value={link.url}
                                                            onChange={e => changeInputLink(e)}
                                                        />
                                        </>    
                                        : <>
                                            <input 
                                                            type="text" 
                                                            name={"network_" + socialNetworkIndex } 
                                                            id={"network_" + socialNetworkIndex } 
                                                            value=""
                                                            onChange={e => changeInputLink(e)}
                                                        />
                                        </>                                
                                    } */}
                                    <input 
                                                            type="text" 
                                                            name={"network_" + socialNetworkIndex } 
                                                            id={"network_" + socialNetworkIndex } 
                                                            value={typeof socialNetwork.links === 'undefined' ? "" : socialNetwork.links[0].url}
                                                            onChange={e => changeInputLink(e)}
                                                        />
                                        <input type="submit" defaultValue="Enregistrer" />
                                    </form>
                                </div>
                            ))}
                            
                            {/* <p>SKILLS</p>
                            <a href="">Web Designer</a><br />
                            <a href="">Web Developer</a><br />
                            <a href="">WordPress</a><br />
                            <a href="">WooCommerce</a><br />
                            <a href="">PHP, .Net</a><br /> */}
                            
                        </div>
                    </div>
                    <div className="col-md-8">
                    <About 
                                    user={user} 
                                    clicked={clicked} 
                                    changeHandler={changeHandler} 
                                    changeHandlerSelect={changeHandlerSelect} 
                                    jobs={jobs} 
                                />
                        {/* <div className="tab-content profile-tab" id="myTabContent">
                            <div className="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                                
                                <About 
                                    user={user} 
                                    clicked={clicked} 
                                    changeHandler={changeHandler} 
                                    changeHandlerSelect={changeHandlerSelect} 
                                    jobs={jobs} 
                                />
                                
                            </div>
                            <div className="tab-pane fade" id="profile" role="tabpanel" aria-labelledby="profile-tab">
                                <div className="row">
                                    <div className="col-md-6">
                                        <label>Experience</label>
                                    </div>
                                    <div className="col-md-6">
                                        <p>Expert</p>
                                    </div>
                                </div>
                                <div className="row">
                                    <div className="col-md-6">
                                        <label>Hourly Rate</label>
                                    </div>
                                    <div className="col-md-6">
                                        <p>10$/hr</p>
                                    </div>
                                </div>
                                <div className="row">
                                    <div className="col-md-6">
                                        <label>Total Projects</label>
                                    </div>
                                    <div className="col-md-6">
                                        <p>230</p>
                                    </div>
                                </div>
                                <div className="row">
                                    <div className="col-md-6">
                                        <label>English Level</label>
                                    </div>
                                    <div className="col-md-6">
                                        <p>Expert</p>
                                    </div>
                                </div>
                                <div className="row">
                                    <div className="col-md-6">
                                        <label>Availability</label>
                                    </div>
                                    <div className="col-md-6">
                                        <p>6 months</p>
                                    </div>
                                </div>
                                <div className="row">
                                    <div className="col-md-12">
                                        <label>Your Bio</label><br />
                                        <p>Your detail description</p>
                                    </div>
                                </div>
                            </div>
                        </div> */}
                    </div>                    
                </div>
            {user.projects.length ? 
            <Projects user={user} /> : 
            <Placeholder.Paragraph style={{ marginTop: 10 }} />
            }
            
        </div>
    )
    // }
}

export default Profil;